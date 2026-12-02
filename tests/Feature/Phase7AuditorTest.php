<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase7AuditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_auditor_roles_receive_403_on_auditor_routes(): void
    {
        $donatur = User::factory()->create(['role' => 'donatur']);
        $amil = User::factory()->create(['role' => 'amil']);

        foreach (['/auditor', '/auditor/log-aktivitas', '/auditor/keuangan-makro', '/auditor/staf'] as $uri) {
            $this->actingAs($donatur)->get($uri)->assertForbidden();
            $this->actingAs($amil)->get($uri)->assertForbidden();
        }
    }

    public function test_auditor_logs_filter_and_verify_chain_work(): void
    {
        $auditor = User::factory()->create(['role' => 'auditor']);
        $logger = app(AuditLogger::class);
        $logger->log('usr_anon_1111', 'donatur', 'register', 'user', 1);
        $last = $logger->log('usr_anon_2222', 'amil', 'verify_donation', 'donation', 5);

        $this->actingAs($auditor)->get('/auditor')->assertOk()->assertSee('Ringkasan Keamanan Sistem');

        $this->actingAs($auditor)->get('/auditor/log-aktivitas?aktor=usr_anon_2222')
            ->assertOk()
            ->assertSee('verify_donation')
            ->assertDontSee('usr_anon_1111');

        $this->actingAs($auditor)->post('/auditor/log-aktivitas/verifikasi')
            ->assertRedirect()
            ->assertSessionHas('success');

        DB::table('audit_logs')->insert([
            'actor_pseudonym' => 'usr_anon_9999',
            'actor_role' => 'amil',
            'aksi' => 'tampered',
            'resource_type' => 'campaign',
            'resource_id' => '1',
            'created_at' => now()->utc()->format('Y-m-d H:i:s'),
            'prev_hash' => $last->hash,
            'hash' => str_repeat('b', 64),
        ]);

        $this->actingAs($auditor)->post('/auditor/log-aktivitas/verifikasi')
            ->assertRedirect()
            ->assertSessionHas('chain_error');
    }

    public function test_auditor_macro_finance_shows_aggregates_without_donor_pii(): void
    {
        $auditor = User::factory()->create(['role' => 'auditor']);
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create([
            'role' => 'donatur',
            'nama_enc' => 'Ahmad Rahasia',
            'email_enc' => 'rahasia@amanah.id',
        ]);

        $campaign = Campaign::create([
            'judul' => 'Wakaf Sekolah',
            'kategori' => 'wakaf',
            'deskripsi' => 'Pembangunan kelas',
            'target_dana' => 20000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 1500000,
            'is_anonymous' => false,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Doa sangat pribadi',
            'status' => 'verified',
            'payment_ref' => 'AMN-3001',
        ]);

        Distribution::create([
            'campaign_id' => $campaign->id,
            'amil_id' => $amil->id,
            'nominal' => 500000,
            'asnaf' => 'fisabilillah',
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Renovasi ruang belajar',
        ]);

        $this->actingAs($auditor)->get('/auditor/keuangan-makro')
            ->assertOk()
            ->assertSee('1.500.000')
            ->assertSee('500.000')
            ->assertSee('1.000.000')
            ->assertDontSee('Ahmad Rahasia')
            ->assertDontSee('rahasia@amanah.id')
            ->assertDontSee('Doa sangat pribadi');
    }

    public function test_auditor_can_create_staff_with_one_time_password_and_toggle_status(): void
    {
        $auditor = User::factory()->create(['role' => 'auditor']);

        $response = $this->actingAs($auditor)->post('/auditor/staf', [
            'nama' => 'Siti Rahmawati',
            'email' => 'siti.amil@amanahzis.id',
            'role' => 'amil',
        ]);

        $response->assertRedirect('/auditor/staf')
            ->assertSessionHas('generated_staff_credentials');

        $creds = session('generated_staff_credentials');
        $this->assertSame('siti.amil@amanahzis.id', $creds['email']);
        $this->assertSame('amil', $creds['role']);
        $this->assertGreaterThanOrEqual(12, strlen($creds['password']));

        $staff = User::findByEmail('siti.amil@amanahzis.id');
        $this->assertNotNull($staff);
        $this->assertSame('active', $staff->status);

        $this->actingAs($auditor)->patch("/auditor/staf/{$staff->id}/status")->assertRedirect();
        $this->assertSame('inactive', $staff->fresh()->status);

        $this->actingAs($auditor)->patch("/auditor/staf/{$auditor->id}/status")
            ->assertSessionHasErrors('staff');

        $this->assertTrue(AuditLog::where('aksi', 'create_staff')->exists());
        $this->assertTrue(AuditLog::where('aksi', 'deactivate_staff')->exists());
    }
}
