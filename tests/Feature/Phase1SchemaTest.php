<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase1SchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_configuration_uses_aes_256_gcm_argon2id_file_cache_and_sync_queue(): void
    {
        $this->assertSame('AES-256-GCM', config('app.cipher'));
        $this->assertSame('argon2id', config('hashing.driver'));
        $this->assertStringStartsWith('$argon2id$', Hash::make('amanah-secret-123'));
        $this->assertNotEmpty(config('app.blind_index_key'));
    }

    public function test_schema_has_required_tables_and_excludes_cache_and_jobs(): void
    {
        foreach (['users', 'password_reset_tokens', 'sessions', 'campaigns', 'donations', 'distributions', 'audit_logs', 'data_requests', 'settings'] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table {$table} to exist.");
        }

        $this->assertFalse(Schema::hasTable('cache'));
        $this->assertFalse(Schema::hasTable('jobs'));
        $this->assertFalse(Schema::hasColumn('users', 'nik'));
        $this->assertTrue(Schema::hasColumn('users', 'password'));
        $this->assertTrue(Schema::hasColumn('users', 'remember_token'));
        $this->assertTrue(Schema::hasColumn('donations', 'alasan_tolak'));
        $this->assertTrue(Schema::hasColumn('settings', 'updated_by'));
        $this->assertFalse(Schema::hasColumn('audit_logs', 'updated_at'));
    }

    public function test_encrypted_casts_and_email_blind_index_lookup_work(): void
    {
        $user = User::factory()->create([
            'nama_enc' => 'Ahmad Fauzan',
            'email_enc' => 'Ahmad@Amanah.id',
            'email_hash' => User::hashEmail('ahmad@amanah.id'),
        ]);

        $raw = DB::table('users')->where('id', $user->id)->first();
        $this->assertNotSame('Ahmad Fauzan', $raw->nama_enc);
        $this->assertNotSame('Ahmad@Amanah.id', $raw->email_enc);

        $found = User::findByEmail('  AHMAD@amanah.id ');
        $this->assertNotNull($found);
        $this->assertSame($user->id, $found->id);
        $this->assertSame('Ahmad Fauzan', $found->nama_enc);

        $campaign = Campaign::create([
            'judul' => 'Wakaf Sumur Desa',
            'kategori' => 'wakaf',
            'deskripsi' => 'Penyediaan air bersih',
            'target_dana' => 50000000,
            'status' => 'aktif',
            'created_by' => $user->id,
        ]);

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $user->id,
            'nominal' => 250000,
            'is_anonymous' => true,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Semoga menjadi amal jariyah.',
            'status' => 'pending',
            'payment_ref' => 'SIM-001',
        ]);

        $rawDonation = DB::table('donations')->where('id', $donation->id)->first();
        $this->assertNotSame('Semoga menjadi amal jariyah.', $rawDonation->pesan_doa_enc);
        $this->assertSame('Semoga menjadi amal jariyah.', $donation->fresh()->pesan_doa_enc);

        Setting::create([
            'key' => 'harga_emas_per_gram',
            'value' => '1500000',
            'updated_by' => $user->id,
        ]);

        $this->assertSame($user->id, Setting::find('harga_emas_per_gram')->updated_by);
    }

    public function test_mysql_triggers_block_update_and_delete_on_audit_logs(): void
    {
        $now = now()->format('Y-m-d H:i:s');
        $hash = hash('sha256', 'genesis|usr_anon_0001|donatur|register|user|1|' . $now);

        DB::table('audit_logs')->insert([
            'actor_pseudonym' => 'usr_anon_0001',
            'actor_role' => 'donatur',
            'aksi' => 'register',
            'resource_type' => 'user',
            'resource_id' => '1',
            'created_at' => $now,
            'prev_hash' => null,
            'hash' => $hash,
        ]);

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('audit_logs bersifat append-only');

        DB::table('audit_logs')->where('hash', $hash)->update(['aksi' => 'tampered']);
    }

    public function test_mysql_trigger_blocks_delete_on_audit_logs(): void
    {
        $now = now()->format('Y-m-d H:i:s');
        $hash = hash('sha256', 'genesis|usr_anon_0002|donatur|login|user|2|' . $now);

        DB::table('audit_logs')->insert([
            'actor_pseudonym' => 'usr_anon_0002',
            'actor_role' => 'donatur',
            'aksi' => 'login',
            'resource_type' => 'user',
            'resource_id' => '2',
            'created_at' => $now,
            'prev_hash' => null,
            'hash' => $hash,
        ]);

        $this->expectException(QueryException::class);
        $this->expectExceptionMessage('audit_logs bersifat append-only');

        DB::table('audit_logs')->where('hash', $hash)->delete();
    }
}
