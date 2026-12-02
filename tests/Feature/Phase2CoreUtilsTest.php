<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\User;
use App\Services\AuditLogger;
use App\Support\Masker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use Tests\TestCase;

class Phase2CoreUtilsTest extends TestCase
{
    use RefreshDatabase;

    public function test_masker_masks_email_and_name(): void
    {
        $this->assertSame('ahm***@amanah.id', Masker::maskEmail('ahmad@amanah.id'));
        $this->assertSame('a***@amanah.id', Masker::maskEmail('ab@amanah.id'));
        $this->assertSame('***@amanah.id', Masker::maskEmail('a@amanah.id'));
        $this->assertSame('***', Masker::maskEmail(null));

        $this->assertSame('A*** F***', Masker::maskName('Ahmad Fauzan'));
        $this->assertSame('Hamba Allah', Masker::maskName(null));
    }

    public function test_encryption_round_trip_and_distinct_ciphertexts_for_same_input(): void
    {
        $cipherOne = Crypt::encryptString('Ahmad Fauzan');
        $cipherTwo = Crypt::encryptString('Ahmad Fauzan');

        $this->assertNotSame($cipherOne, $cipherTwo);
        $this->assertSame('Ahmad Fauzan', Crypt::decryptString($cipherOne));
        $this->assertSame('Ahmad Fauzan', Crypt::decryptString($cipherTwo));

        $userOne = User::factory()->create(['nama_enc' => 'Ahmad Fauzan']);
        $userTwo = User::factory()->create(['nama_enc' => 'Ahmad Fauzan']);

        $rawOne = DB::table('users')->where('id', $userOne->id)->value('nama_enc');
        $rawTwo = DB::table('users')->where('id', $userTwo->id)->value('nama_enc');

        $this->assertNotSame($rawOne, $rawTwo);
        $this->assertSame('Ahmad Fauzan', $userOne->fresh()->nama_enc);
        $this->assertSame('Ahmad Fauzan', $userTwo->fresh()->nama_enc);
    }

    public function test_audit_logger_chains_hashes_rejects_email_and_detects_tampering(): void
    {
        $logger = app(AuditLogger::class);

        $first = $logger->log('usr_anon_0001', 'donatur', 'register', 'user', 1);
        $second = $logger->log('usr_anon_0002', 'amil', 'create_campaign', 'campaign', 10);

        $this->assertNull($first->prev_hash);
        $this->assertSame($first->hash, $second->prev_hash);
        $this->assertNull($logger->verifyChain());

        DB::table('audit_logs')->insert([
            'actor_pseudonym' => 'usr_anon_0003',
            'actor_role' => 'amil',
            'aksi' => 'verify_donation',
            'resource_type' => 'donation',
            'resource_id' => '99',
            'created_at' => now()->utc()->format('Y-m-d H:i:s'),
            'prev_hash' => $second->hash,
            'hash' => str_repeat('a', 64),
        ]);

        $corrupted = $logger->verifyChain();
        $this->assertInstanceOf(AuditLog::class, $corrupted);
        $this->assertSame(str_repeat('a', 64), $corrupted->hash);
    }

    public function test_audit_logger_rejects_plaintext_email_as_actor_pseudonym(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(AuditLogger::class)->log('ahmad@amanah.id', 'donatur', 'login', 'user', 1);
    }

    public function test_role_middleware_enforces_server_side_403_and_policies_isolate_roles(): void
    {
        Route::middleware(['web', 'role:amil'])->get('/_test/amil-only', fn () => response('ok', 200));
        Route::middleware(['web', 'role:auditor'])->get('/_test/auditor-only', fn () => response('ok', 200));

        $donatur = User::factory()->create(['role' => 'donatur']);
        $amil = User::factory()->create(['role' => 'amil']);
        $inactiveAmil = User::factory()->create(['role' => 'amil', 'status' => 'inactive']);
        $auditor = User::factory()->create(['role' => 'auditor']);

        $this->get('/_test/amil-only')->assertForbidden();
        $this->actingAs($donatur)->get('/_test/amil-only')->assertForbidden();
        $this->actingAs($auditor)->get('/_test/amil-only')->assertForbidden();
        $this->actingAs($inactiveAmil)->get('/_test/amil-only')->assertForbidden();
        $this->actingAs($amil)->get('/_test/amil-only')->assertOk();

        $this->actingAs($amil)->get('/_test/auditor-only')->assertForbidden();
        $this->actingAs($auditor)->get('/_test/auditor-only')->assertOk();

        $campaign = Campaign::create([
            'judul' => 'Program Yatim',
            'kategori' => 'zakat',
            'deskripsi' => 'Bantuan pendidikan',
            'target_dana' => 10000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 100000,
            'is_anonymous' => true,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Barakallah',
            'status' => 'pending',
            'payment_ref' => 'SIM-002',
        ]);

        $this->assertFalse(Gate::forUser($auditor)->allows('viewAny', Donation::class));
        $this->assertFalse(Gate::forUser($auditor)->allows('view', $donation));
        $this->assertFalse(Gate::forUser($auditor)->allows('decryptPrayer', $donation));
        $this->assertFalse(Gate::forUser($auditor)->allows('view-donor-pii'));
        $this->assertTrue(Gate::forUser($auditor)->allows('viewAny', AuditLog::class));
        $this->assertTrue(Gate::forUser($auditor)->allows('manage-staff'));

        $this->assertTrue(Gate::forUser($amil)->allows('verify', $donation));
        $this->assertTrue(Gate::forUser($amil)->allows('decryptPrayer', $donation));
        $this->assertTrue(Gate::forUser($amil)->allows('create', Distribution::class));
        $this->assertFalse(Gate::forUser($amil)->allows('manage-staff'));

        $this->assertTrue(Gate::forUser($donatur)->allows('view', $donation));
        $this->assertFalse(Gate::forUser($donatur)->allows('create', Campaign::class));
        $this->assertFalse(Gate::forUser($donatur)->allows('viewAny', AuditLog::class));
    }
}
