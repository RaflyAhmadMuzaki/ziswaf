<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Distribution;
use App\Models\Donation;
use App\Models\Setting;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $auditLogger = app(AuditLogger::class);

        $auditor = User::create([
            'pseudonym' => 'usr_anon_0001',
            'role' => 'auditor',
            'nama_enc' => 'Siti Rahmawati',
            'email_enc' => 'auditor@amanahzis.id',
            'email_hash' => User::hashEmail('auditor@amanahzis.id'),
            'password' => 'AmanahAuditor!2026',
            'status' => 'active',
        ]);

        $amil1 = User::create([
            'pseudonym' => 'usr_anon_0002',
            'role' => 'amil',
            'nama_enc' => 'Ahmad Fauzi',
            'email_enc' => 'amil1@amanahzis.id',
            'email_hash' => User::hashEmail('amil1@amanahzis.id'),
            'password' => 'AmanahAmil!2026',
            'status' => 'active',
        ]);

        $amil2 = User::create([
            'pseudonym' => 'usr_anon_0003',
            'role' => 'amil',
            'nama_enc' => 'Hendra Wijaya',
            'email_enc' => 'amil2@amanahzis.id',
            'email_hash' => User::hashEmail('amil2@amanahzis.id'),
            'password' => 'AmanahAmil!2026',
            'status' => 'active',
        ]);

        $donaturs = [];
        for ($i = 1; $i <= 5; $i++) {
            $email = "donatur{$i}@amanahzis.id";
            $donaturs[] = User::create([
                'pseudonym' => 'usr_anon_' . str_pad((string) (1000 + $i), 4, '0', STR_PAD_LEFT),
                'role' => 'donatur',
                'nama_enc' => "Donatur Fiktif {$i}",
                'email_enc' => $email,
                'email_hash' => User::hashEmail($email),
                'password' => 'AmanahDonatur!2026',
                'status' => 'active',
            ]);
        }

        foreach ([
            'harga_emas_per_gram' => '1500000',
            'nominal_fitrah_per_jiwa' => '45000',
            'nisab_maal' => '127500000',
        ] as $key => $value) {
            Setting::create([
                'key' => $key,
                'value' => $value,
                'updated_by' => $amil1->id,
            ]);
        }

        $campaignDefs = [
            ['judul' => 'Beasiswa Santri Yatim', 'kategori' => 'zakat', 'deskripsi' => 'Dukungan biaya pendidikan dan asrama bagi santri yatim.', 'target_dana' => 120000000, 'status' => 'aktif'],
            ['judul' => 'Zakat Produktif UMKM Dhuafa', 'kategori' => 'zakat', 'deskripsi' => 'Modal usaha mikro bagi keluarga prasejahtera.', 'target_dana' => 80000000, 'status' => 'aktif'],
            ['judul' => 'Pangan Dhuafa & Lansia', 'kategori' => 'sedekah', 'deskripsi' => 'Distribusi paket sembako bulanan tanpa dokumentasi wajah penerima.', 'target_dana' => 50000000, 'status' => 'aktif'],
            ['judul' => 'Klinik Gratis Umat', 'kategori' => 'sedekah', 'deskripsi' => 'Pengadaan obat esensial dan pemeriksaan medis keliling.', 'target_dana' => 75000000, 'status' => 'aktif'],
            ['judul' => 'Pembangunan Masjid Desa', 'kategori' => 'wakaf', 'deskripsi' => 'Pembangunan ruang shalat utama dan fasilitas wudhu layak.', 'target_dana' => 100000000, 'status' => 'aktif'],
            ['judul' => 'Wakaf Sumur Bor Desa Kering', 'kategori' => 'wakaf', 'deskripsi' => 'Penyediaan akses air bersih untuk warga terdampak kekeringan.', 'target_dana' => 45000000, 'status' => 'selesai'],
            ['judul' => 'Santunan Ibnu Sabil', 'kategori' => 'zakat', 'deskripsi' => 'Bantuan darurat musafir yang kehabisan bekal.', 'target_dana' => 30000000, 'status' => 'aktif'],
            ['judul' => 'Perpustakaan Rumah Tahfidz', 'kategori' => 'wakaf', 'deskripsi' => 'Pengadaan kitab dan fasilitas belajar santri penghafal Al-Quran.', 'target_dana' => 40000000, 'status' => 'aktif'],
        ];

        $campaigns = [];
        foreach ($campaignDefs as $idx => $def) {
            $creator = $idx % 2 === 0 ? $amil1 : $amil2;
            $campaigns[] = Campaign::create([
                ...$def,
                'created_by' => $creator->id,
            ]);
        }

        $donationSamples = [
            ['c' => 0, 'd' => 0, 'nom' => 2500000, 'anon' => true, 'hide' => false, 'doa' => 'Semoga menjadi ilmu bermanfaat.', 'status' => 'verified'],
            ['c' => 0, 'd' => 1, 'nom' => 1500000, 'anon' => true, 'hide' => true, 'doa' => 'Mohon doa kelancaran rezeki.', 'status' => 'verified'],
            ['c' => 1, 'd' => 2, 'nom' => 3000000, 'anon' => false, 'hide' => false, 'doa' => 'Semoga usaha dhuafa berkembang.', 'status' => 'verified'],
            ['c' => 2, 'd' => 3, 'nom' => 750000, 'anon' => true, 'hide' => true, 'doa' => null, 'status' => 'verified'],
            ['c' => 3, 'd' => 4, 'nom' => 1250000, 'anon' => true, 'hide' => false, 'doa' => 'Semoga saudara kita diberi kesembuhan.', 'status' => 'verified'],
            ['c' => 4, 'd' => 0, 'nom' => 5000000, 'anon' => true, 'hide' => false, 'doa' => 'Wakaf atas nama orang tua.', 'status' => 'verified'],
            ['c' => 5, 'd' => 1, 'nom' => 45000000, 'anon' => true, 'hide' => false, 'doa' => 'Air mengalir abadi.', 'status' => 'verified'],
            ['c' => 2, 'd' => 2, 'nom' => 500000, 'anon' => true, 'hide' => false, 'doa' => 'Menunggu verifikasi.', 'status' => 'pending'],
            ['c' => 4, 'd' => 3, 'nom' => 1000000, 'anon' => false, 'hide' => false, 'doa' => 'Titip doa keluarga.', 'status' => 'pending'],
            ['c' => 3, 'd' => 4, 'nom' => 200000, 'anon' => true, 'hide' => false, 'doa' => null, 'status' => 'rejected', 'alasan' => 'Mutasi transfer tidak ditemukan.'],
        ];

        foreach ($donationSamples as $idx => $s) {
            Donation::create([
                'campaign_id' => $campaigns[$s['c']]->id,
                'donatur_id' => $donaturs[$s['d']]->id,
                'nominal' => $s['nom'],
                'is_anonymous' => $s['anon'],
                'hide_amount' => $s['hide'],
                'pesan_doa_enc' => $s['doa'],
                'status' => $s['status'],
                'payment_ref' => 'QRIS · AMN-SEED-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT),
                'verified_by' => $s['status'] === 'pending' ? null : $amil1->id,
                'alasan_tolak' => $s['alasan'] ?? null,
            ]);
        }

        Distribution::create([
            'campaign_id' => $campaigns[0]->id,
            'amil_id' => $amil1->id,
            'nominal' => 1500000,
            'asnaf' => 'fakir',
            'tanggal' => now()->subDays(3)->toDateString(),
            'keterangan' => 'Penyaluran beasiswa tahap pertama untuk santri yatim.',
        ]);

        Distribution::create([
            'campaign_id' => $campaigns[2]->id,
            'amil_id' => $amil2->id,
            'nominal' => 500000,
            'asnaf' => 'miskin',
            'tanggal' => now()->subDays(2)->toDateString(),
            'keterangan' => 'Distribusi paket pangan wilayah binaan.',
        ]);

        Distribution::create([
            'campaign_id' => $campaigns[5]->id,
            'amil_id' => $amil1->id,
            'nominal' => 20000000,
            'asnaf' => 'fisabilillah',
            'tanggal' => now()->subDay()->toDateString(),
            'keterangan' => 'Pengeboran sumur air bersih desa kekeringan.',
        ]);

        $auditLogger->log($amil1->pseudonym, $amil1->role, 'update_settings', 'setting', 'zakat_parameters');
        $auditLogger->log($amil1->pseudonym, $amil1->role, 'create_campaign', 'campaign', $campaigns[0]->id);
        $auditLogger->log($amil1->pseudonym, $amil1->role, 'verify_donation', 'donation', 1);
        $auditLogger->log($amil2->pseudonym, $amil2->role, 'create_distribution', 'distribution', 2);
        $auditLogger->log($auditor->pseudonym, $auditor->role, 'verify_audit_chain', 'audit_log', 'intact');
    }
}
