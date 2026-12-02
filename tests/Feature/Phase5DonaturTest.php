<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\DataRequest;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase5DonaturTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_filters_categories_counts_verified_progress_and_masks_anonymous_feed(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create(['role' => 'donatur', 'nama_enc' => 'Ahmad Fauzan']);

        $zakat = Campaign::create([
            'judul' => 'Beasiswa Yatim',
            'kategori' => 'zakat',
            'deskripsi' => 'Program beasiswa',
            'target_dana' => 1000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        Campaign::create([
            'judul' => 'Klinik Gratis',
            'kategori' => 'sedekah',
            'deskripsi' => 'Layanan medis',
            'target_dana' => 500000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        Donation::create([
            'campaign_id' => $zakat->id,
            'donatur_id' => $donatur->id,
            'nominal' => 500000,
            'is_anonymous' => true,
            'hide_amount' => true,
            'status' => 'verified',
            'payment_ref' => 'AMN-1',
        ]);

        Donation::create([
            'campaign_id' => $zakat->id,
            'donatur_id' => $donatur->id,
            'nominal' => 250000,
            'is_anonymous' => false,
            'hide_amount' => false,
            'status' => 'pending',
            'payment_ref' => 'AMN-2',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Beasiswa Yatim')
            ->assertSee('Klinik Gratis')
            ->assertSee('50%')
            ->assertSee('Hamba Allah berdonasi (Nominal Disembunyikan)')
            ->assertDontSee('Ahmad Fauzan');

        $this->get('/?kategori=zakat')->assertOk()
            ->assertSee('Beasiswa Yatim')
            ->assertDontSee('Klinik Gratis');

        $this->get('/?kategori=wakaf')->assertOk()
            ->assertSee('Kategori Sedang Kosong');
    }

    public function test_kalkulator_zakat_uses_settings_and_does_not_persist_inputs(): void
    {
        Setting::create(['key' => 'harga_emas_per_gram', 'value' => '1000000']);
        Setting::create(['key' => 'nominal_fitrah_per_jiwa', 'value' => '40000']);

        $this->get('/kalkulator-zakat')
            ->assertOk()
            ->assertSee('85.000.000')
            ->assertSee('40.000');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_donation_flow_validates_encrypts_prayer_simulates_payment_and_enforces_owner(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create(['role' => 'donatur']);
        $otherDonatur = User::factory()->create(['role' => 'donatur']);

        $campaign = Campaign::create([
            'judul' => 'Pembangunan Masjid',
            'kategori' => 'wakaf',
            'deskripsi' => 'Wakaf masjid',
            'target_dana' => 10000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        $this->actingAs($donatur)->post('/donasi', [
            'campaign_id' => $campaign->id,
            'nominal' => 5000,
        ])->assertSessionHasErrors(['nominal', 'persetujuan_amanah']);

        $response = $this->actingAs($donatur)->post('/donasi', [
            'campaign_id' => $campaign->id,
            'nominal' => 500000,
            'is_anonymous' => '1',
            'hide_amount' => '0',
            'pesan_doa' => 'Semoga berkah untuk umat.',
            'persetujuan_amanah' => '1',
        ]);

        $donation = Donation::firstOrFail();
        $response->assertRedirect(route('donasi.payment', $donation));
        $this->assertSame('pending', $donation->status);

        $rawPrayer = DB::table('donations')->where('id', $donation->id)->value('pesan_doa_enc');
        $this->assertNotSame('Semoga berkah untuk umat.', $rawPrayer);
        $this->assertSame('Semoga berkah untuk umat.', $donation->pesan_doa_enc);

        $this->actingAs($otherDonatur)->get(route('donasi.payment', $donation))->assertForbidden();

        $this->actingAs($donatur)->post(route('donasi.confirm', $donation), [
            'metode' => 'QRIS',
        ])->assertRedirect(route('donasi.success', $donation));

        $this->assertStringStartsWith('QRIS · ', $donation->fresh()->payment_ref);
        $this->actingAs($donatur)->get(route('donasi.success', $donation))
            ->assertOk()
            ->assertSee('Jazakumullahu Khairan.');
        $this->actingAs($donatur)->get(route('donasi.receipt', $donation))
            ->assertOk()
            ->assertSee('Pembangunan Masjid');
    }

    public function test_privacy_dashboard_export_json_and_delete_account_anonymizes_correctly(): void
    {
        $amil = User::factory()->create(['role' => 'amil']);
        $donatur = User::factory()->create([
            'role' => 'donatur',
            'nama_enc' => 'Ahmad Fauzan',
            'email_enc' => 'ahmad@amanah.id',
            'email_hash' => User::hashEmail('ahmad@amanah.id'),
        ]);

        $campaign = Campaign::create([
            'judul' => 'Beasiswa Santri',
            'kategori' => 'zakat',
            'deskripsi' => 'Beasiswa',
            'target_dana' => 5000000,
            'status' => 'aktif',
            'created_by' => $amil->id,
        ]);

        $donation = Donation::create([
            'campaign_id' => $campaign->id,
            'donatur_id' => $donatur->id,
            'nominal' => 300000,
            'is_anonymous' => true,
            'hide_amount' => false,
            'pesan_doa_enc' => 'Doa rahasia',
            'status' => 'verified',
            'payment_ref' => 'AMN-99',
        ]);

        $this->actingAs($donatur)->get('/dasbor-privasi')
            ->assertOk()
            ->assertSee('ahm***@amanah.id')
            ->assertSee('AES-256-GCM Ciphertext');

        $this->actingAs($donatur)->patch(route('donatur.privacy.visibility', $donation), [
            'is_anonymous' => '1',
            'hide_amount' => '1',
        ])->assertSessionHas('success', 'Preferensi privasi berhasil disimpan secara otomatis');

        $exportResponse = $this->actingAs($donatur)->post('/dasbor-privasi/ekspor');
        $exportResponse->assertOk()
            ->assertJsonPath('akun.nama', 'Ahmad Fauzan')
            ->assertJsonPath('akun.email', 'ahmad@amanah.id')
            ->assertJsonPath('riwayat_donasi.0.pesan_doa', 'Doa rahasia');

        $this->assertDatabaseHas('data_requests', [
            'user_id' => $donatur->id,
            'jenis' => 'ekspor',
            'status' => 'completed',
        ]);

        $this->actingAs($donatur)->post('/dasbor-privasi/hapus-akun', [
            'konfirmasi' => 'SALAH',
        ])->assertSessionHasErrors('konfirmasi');

        $this->actingAs($donatur)->post('/dasbor-privasi/hapus-akun', [
            'konfirmasi' => 'HAPUS',
        ])->assertRedirect('/');

        $this->assertGuest();

        $freshUser = $donatur->fresh();
        $this->assertSame('anonymized', $freshUser->status);
        $this->assertNull($freshUser->email_hash);
        $this->assertNotNull($freshUser->anonymized_at);
        $this->assertSame('Hamba Allah (Dihapus)', $freshUser->nama_enc);

        $freshDonation = $donation->fresh();
        $this->assertNull($freshDonation->donatur_id);
        $this->assertNull($freshDonation->pesan_doa_enc);
        $this->assertTrue($freshDonation->is_anonymous);
        $this->assertSame('300000.00', $freshDonation->nominal);

        $this->assertDatabaseHas('data_requests', [
            'user_id' => $donatur->id,
            'jenis' => 'hapus',
            'status' => 'completed',
        ]);
        $this->assertTrue(AuditLog::where('aksi', 'delete_account_anonymized')->exists());
    }
}
