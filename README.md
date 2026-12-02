Dibuat dan disusun oleh Kelompok 6:
- Muhammad Faishal Al Bukhari - 1247050018
- Raidha Zulfa Wardatunnisa - 1247050123
- Raditya Dwi Septian - 1247050002
- Rafly Ahmad Muzaki - 1247050019

# AmanahZis — Platform ZISWAF Privacy-First Berbasis Etika Islam

## Apa Itu AmanahZis?
**AmanahZis** adalah aplikasi web pengelolaan Zakat, Infak, Sedekah, dan Wakaf (ZISWAF) yang dirancang dengan pendekatan *privacy-by-design* untuk menjaga kerahasiaan identitas donatur dan kehormatan penerima manfaat (*mustahik*) tanpa mengorbankan akuntabilitas keuangan.

## Latar Belakang & Tujuan
Data transaksi ZISWAF bersifat sensitif: kebocoran identitas donatur, nominal harta, maupun kondisi ekonomi penerima manfaat dapat memicu pelanggaran privasi, pengintaian (*tajassus*), maupun perendahan martabat (*hifz al-irdh*).

Tujuan pengembangan AmanahZis:
1. Menerapkan prinsip **amanah** dan **data minimization** pada pengumpulan data ZISWAF (tanpa menyimpan NIK).
2. Memberikan kendali penuh kepada donatur atas visibilitas identitas, ekspor data, dan hak penghapusan identitas (*Right to be Forgotten*).
3. Memisahkan wewenang secara ketat antara pengelola dana (`amil`) dan pengawas integritas (`auditor`) agar audit tetap dapat berjalan tanpa membuka data pribadi donatur.

## Tiga Peran & Hak Akses
| Peran | Hak Akses Utama | Batasan Privasi |
| --- | --- | --- |
| **Donatur** | Jelajahi kampanye, hitung zakat, berdonasi, kelola visibilitas, unduh bukti cetak, ekspor JSON, hapus akun. | Tidak dapat mengakses halaman `/amil` maupun `/auditor` (`403`). |
| **Amil** | Ringkasan operasional, CRUD kampanye, verifikasi/tolak transaksi, catat penyaluran per 8 asnaf, pengaturan nisab & fitrah. | Melihat nama/email donatur dalam bentuk ter-mask (atau *Hamba Allah* jika anonim); hanya berhak mendekripsi pesan & doa. |
| **Auditor** | Ringkasan keamanan, log aktivitas sistem + verifikasi rantai SHA-256, keuangan makro, manajemen akun staf (`amil`/`auditor`). | **Tidak memiliki route** untuk membuka daftar transaksi individual maupun data pribadi donatur. |

## Daftar Fitur
- **Publik & Donatur**: Beranda filter kategori (`Zakat`, `Sedekah`, `Wakaf`), feed donasi anonim, Laporan Transparansi Publik (`/laporan-transparansi`), Kalkulator Zakat Maal & Fitrah lokal tanpa pelacakan (`/kalkulator-zakat`), alur donasi + simulasi pembayaran, Dasbor Privasi (`/dasbor-privasi`) dengan tabel transparansi data, ekspor JSON, bukti cetak PDF, dan hapus akun.
- **Amil (`/amil`)**: Ringkasan KPI & grafik Chart.js, CRUD kampanye, daftar transaksi dengan masking & verifikasi/tolak wajib alasan, laporan & pencatatan penyaluran atomik per 8 asnaf, serta pengaturan harga emas & fitrah.
- **Auditor (`/auditor`)**: Ringkasan keamanan & grafik aktivitas, Log Aktivitas dengan filter dan tombol *Verifikasi Integritas Log*, Keuangan Makro per kategori & 8 asnaf, serta Manajemen Staf dengan password awal sekali tampil.

## Teknologi yang Digunakan
- **Backend**: Laravel 12 (PHP 8.2+), Eloquent ORM, Form Request Validation
- **Database**: MySQL (XAMPP)
- **Frontend**: Blade Templates, Tailwind CSS v4 (Vite), Alpine.js, Chart.js
- **Pengujian**: PHPUnit

## Ringkasan Arsitektur & Keamanan
- **Enkripsi Level Field (`AES-256-GCM`)**: Kolom sensitif (`users.nama_enc`, `users.email_enc`, `donations.pesan_doa_enc`) dienkripsi menggunakan cipher `AES-256-GCM` melalui cast `'encrypted'` Eloquent dengan `APP_KEY` dari `.env`.
- **Blind Index Email (`HMAC-SHA256`)**: Pencarian akun saat login menggunakan `users.email_hash` dengan kunci terpisah (`BLIND_INDEX_KEY`) sehingga tidak ada indeks email plaintext di database.
- **Password Hashing (`Argon2id`) & Session Aman**: Password di-hash dengan `argon2id`, cookie sesi bersifat `httpOnly` dan `sameSite=lax`, serta rate limiting pada endpoint `/login` dan `/register`.
- **Audit Log Berantai (`SHA-256`) & Append-Only**: Setiap aksi penting dicatat oleh `AuditLogger` menggunakan `actor_pseudonym` (`usr_anon_NNNN`) dalam transaksi DB + `lockForUpdate()`, disertai trigger MySQL `BEFORE UPDATE` dan `BEFORE DELETE` yang menolak perubahan (`SIGNAL SQLSTATE '45000'`).
- **Anonimisasi Saat Hapus Akun**: Identitas user dan `pesan_doa_enc` dihapus permanen, sedangkan baris nominal transaksi tetap dipertahankan dengan `donatur_id = NULL` demi menjaga integritas pembukuan zakat/sedekah.
- **Security Headers & CSRF**: Seluruh form dilindungi CSRF token Laravel, validasi memakai `FormRequest`, dan response web dilengkapi header `Content-Security-Policy`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, dan `Referrer-Policy`.

## Pemetaan Singkat Prinsip Etika Islam
Rincian lengkap beserta path berkas kode (`// ETHICS:`) tersedia di `docs/ETHICS_MAPPING.md`:
- **Amanah** (`QS An-Nisa:58 [VERIFIKASI TIM]`): Audit log berantai SHA-256, trigger append-only, pengecekan saldo penyaluran atomik, dan pemisahan peran RBAC.
- **Larangan Tajassus** (`QS Al-Hujurat:12 [VERIFIKASI TIM]`): Auditor tidak dapat membuka PII donatur; staf Amil melihat data ter-mask; log hanya mencatat pseudonim.
- **Sedekah Rahasia** (`QS Al-Baqarah:271 [VERIFIKASI TIM]`): Opsi donasi sebagai *Hamba Allah* dan sembunyikan nominal.
- **Data Minimization, *Hifz al-Irdh*, *Hifz al-Mal*, *Hifz al-Nafs***: Tidak ada penyimpanan NIK, penyaluran hanya mencatat kategori 8 asnaf tanpa identitas pribadi penerima, serta kalkulator zakat tidak menyimpan data harta ke server.

## Cara Instalasi
1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   composer install
   npm install
   ```
2. Salin konfigurasi lingkungan:
   ```bash
   cp .env.example .env
   ```
3. Sesuaikan koneksi MySQL di `.env` (`DB_DATABASE=ziswaf`, `DB_USERNAME=root`, `DB_PASSWORD=`), lalu generate `APP_KEY` dan isi `BLIND_INDEX_KEY` serta `DATA_ENCRYPTION_KEY` (32-byte base64):
   ```bash
   php artisan key:generate
   ```
4. Jalankan migrasi dan seeder (pastikan database MySQL `ziswaf` sudah dibuat):
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Jalankan asset bundler dan server lokal:
   ```bash
   npm run dev
   php artisan serve
   ```

## Akun Demo (Hasil Seeder)
| Peran | Email | Kata Sandi |
| --- | --- | --- |
| **Auditor** | `auditor@amanahzis.id` | `AmanahAuditor!2026` |
| **Amil 1** | `amil1@amanahzis.id` | `AmanahAmil!2026` |
| **Amil 2** | `amil2@amanahzis.id` | `AmanahAmil!2026` |
| **Donatur 1–5** | `donatur1@amanahzis.id` s.d. `donatur5@amanahzis.id` | `AmanahDonatur!2026` |

## Cara Menjalankan Test
```bash
php artisan test
```
Atau langsung melalui PHPUnit:
```bash
php vendor/bin/phpunit
```

## Batasan yang Diakui Jujur
1. **Enkripsi Level Field Bukan E2EE Penuh**: Enkripsi dilakukan di server aplikasi menggunakan `APP_KEY` agar fitur akun donatur dan dekripsi pesan doa oleh Amil dapat berjalan; sistem ini bukan *end-to-end encryption* (E2EE) berbasis kunci klien.
2. **Pembayaran Hanya Simulasi**: Alur pembayaran donasi merupakan simulasi pemilihan metode (`QRIS`, `Virtual Account`, `Transfer Bank`) tanpa integrasi payment gateway sungguhan.
3. **Audit Trail Bersifat *Tamper-Evident***: Rantai hash `SHA-256` dan trigger MySQL berfungsi mendeteksi manipulasi (*tamper-evident*), **bukan** sistem kriptografi *zero-knowledge*.
