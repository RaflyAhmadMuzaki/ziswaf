<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase6AmilTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_amil_roles_receive_403_on_amil_routes(): void
    {
        $donatur = User::factory()->create(['role' => 'donatur']);
        $auditor = User::factory()->create(['role' => 'auditor']);

        foreach (['/amil', '/amil/kampanye', '/amil/transaksi', '/amil/penyaluran', '/amil/pengaturan'] as $uri) {
            $this->actingAs($donatur)->get($uri)->assertForbidden();
            $this->actingAs($auditor)->get($uri)->assertForbidden();
        }
    }

    public function test_amil_dashboard_and_campaign_crud_work_with_audit_logs(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);

        $this->actingAs($amil)->get('/amil')->assertOk()->assertSee('Ringkasan Penyaluran Bulan Ini');

        $this->actingAs($amil)->post('/amil/kampanye', [
            'judul' => 'Wakaf Al-Quran',
            'kategori' => 'wakaf',
            'deskripsi' => 'Pengadaan mushaf untuk pelosok negeri.',
            'target_dana' => 25000000,
            'status' => 'aktif',
        ])->assertRedirect('/amil/kampanye');

        $campaign = Campaign::where('judul', 'Wakaf Al-Quran')->firstOrFail();

        $this->actingAs($amil)->put("/amil/kampanye/{$campaign->id}", [
            'judul' => 'Wakaf Al-Quran Nusantara',
            'kategori' => 'wakaf',
            'deskripsi' => 'Pengadaan mushaf untuk pelosok nusantara.',
            'target_dana' => 30000000,
            'status' => 'aktif',
        ])->assertRedirect('/amil/kampanye');

        $this->assertSame('Wakaf Al-Quran Nusantara', $campaign->fresh()->judul);

        $this->actingAs($amil)->delete("/amil/kampanye/{$campaign->id}")->assertRedirect('/amil/kampanye');
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);

        $this->assertTrue(AuditLog::where('aksi', 'create_campaign')->exists());
        $this->assertTrue(AuditLog::where('aksi', 'update_campaign')->exists());
        $this->assertTrue(AuditLog::where('aksi', 'delete_campaign')->exists());
    }

    public function test_amil_transactions_mask_pii_decrypt_prayer_and_verify_or_reject(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create([
            'role' => 'donatur',
            'nama_enc' => 'Ahmad Fauzan',
            'email_enc' => 'ahmad@amanah.id',
        ]);

        $campaign = Campaign::create([
            'judul' => 'Beasiswa Yatim',
            'kategori' => 'zakat',
            'deskripsi' => 'Beasiswa santri',
            'target_dana' => 10000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        $anonDonation = Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 500000,
            'is_anonymous' => true,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Doa khusus untuk yatim.',
            'status' => 'pending',
            'payment_ref' => 'AMN-1001',
        ]);

        $namedDonation = Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 250000,
            'is_anonymous' => false,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Semoga bermanfaat.',
            'status' => 'pending',
            'payment_ref' => 'AMN-1002',
        ]);

        $this->actingAs($amil)->get('/amil/transaksi')
            ->assertOk()
            ->assertSee('Hamba Allah')
            ->assertSee('A*** F***')
            ->assertSee('ahm***@amanah.id')
            ->assertSee('Doa khusus untuk yatim.')
            ->assertDontSee('Ahmad Fauzan')
            ->assertDontSee('ahmad@amanah.id');

        $this->actingAs($amil)->post("/amil/transaksi/{$anonDonation->id}/verifikasi")->assertRedirect();
        $this->assertSame('verified', $anonDonation->fresh()->status);

        $this->actingAs($amil)->post("/amil/transaksi/{$namedDonation->id}/tolak", [
            'alasan_tolak' => '',
        ])->assertSessionHasErrors('alasan_tolak');

        $this->actingAs($amil)->post("/amil/transaksi/{$namedDonation->id}/tolak", [
            'alasan_tolak' => 'Bukti transfer tidak ditemukan.',
        ])->assertRedirect();

        $this->assertSame('rejected', $namedDonation->fresh()->status);
        $this->assertSame('Bukti transfer tidak ditemukan.', $namedDonation->fresh()->alasan_tolak);
        $this->assertTrue(AuditLog::where('aksi', 'verify_donation')->exists());
        $this->assertTrue(AuditLog::where('aksi', 'reject_donation')->exists());
    }

    public function test_amil_distribution_prevents_overdraft_and_settings_update_logs_audit(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $campaign = Campaign::create([
            'judul' => 'Pangan Dhuafa',
            'kategori' => 'sedekah',
            'deskripsi' => 'Sembako',
            'target_dana' => 5000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => null,
            'nominal' => 500000,
            'is_anonymous' => true,
            'hide_amount' => false,
            'status' => 'verified',
            'payment_ref' => 'AMN-2001',
        ]);

        $this->actingAs($amil)->post('/amil/penyaluran', [
            'campaign_id' => $campaign->id,
            'nominal' => 600000,
            'asnaf' => 'fakir',
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Melebihi saldo',
        ])->assertSessionHasErrors('nominal');

        $this->actingAs($amil)->post('/amil/penyaluran', [
            'campaign_id' => $campaign->id,
            'nominal' => 400000,
            'asnaf' => 'fakir',
            'tanggal' => now()->format('Y-m-d'),
            'keterangan' => 'Paket pangan fakir',
        ])->assertRedirect('/amil/penyaluran');

        $this->assertDatabaseHas('distributions', [
            'campaign_id' => $campaign->id,
            'nominal' => 400000,
            'asnaf' => 'fakir',
        ]);

        $this->actingAs($amil)->put('/amil/pengaturan', [
            'harga_emas_per_gram' => 1600000,
            'nominal_fitrah_per_jiwa' => 50000,
        ])->assertRedirect('/amil/pengaturan');

        $this->assertSame('136000000', Setting::find('nisab_maal')->value);
        $this->assertTrue(AuditLog::where('aksi', 'create_distribution')->exists());
        $this->assertTrue(AuditLog::where('aksi', 'update_settings')->exists());
    }
}
