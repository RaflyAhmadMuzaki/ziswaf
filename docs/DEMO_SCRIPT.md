# Skenario Demo Presentasi — AmanahZis (7–10 Menit)

## Persiapan Sebelum Demo
1. Pastikan MySQL aktif dan jalankan `php artisan migrate:fresh --seed`.
2. Jalankan `npm run dev` dan `php artisan serve` (`http://127.0.0.1:8000`).
3. Siapkan 3 tab/jendela browser (atau mode incognito untuk memisahkan sesi Donatur, Amil, dan Auditor).

---

## Menit 0:00 – 1:30 | Beranda Publik & Laporan Transparansi (Tanpa Login)
1. Buka `http://127.0.0.1:8000/` (**Beranda**).
   - Tunjukkan hero *Privacy-First & Anti-Tajassus*, filter tab **Semua / Zakat / Sedekah / Wakaf** (`?kategori=zakat`), serta feed **Aktivitas Donasi Terbaru** yang menampilkan **Hamba Allah** dan **Nominal Disembunyikan**.
2. Buka `/laporan-transparansi` (**Laporan Transparansi Publik**).
   - Jelaskan bahwa publik hanya melihat agregat total terhimpun, tersalurkan per kategori ZISWAF, dan penyaluran per 8 asnaf tanpa satu pun data pribadi donatur atau mustahik.

## Menit 1:30 – 3:00 | Kalkulator Zakat & Alur Donasi Terenkripsi (Sisi Donatur)
1. Buka `/kalkulator-zakat`.
   - Masukkan contoh harta bersih di atas nisab (`Rp 120.000.000` atau `Rp 150.000.000`), centang **Haul**, dan tunjukkan perhitungan 2,5% yang berjalan lokal tanpa menyimpan input ke database.
   - Klik **Tunaikan Zakat Sekarang**.
2. Login sebagai donatur demo: `donatur1@amanahzis.id` / `AmanahDonatur!2026`.
3. Pada `/donasi`, tunjukkan toggle **Berdonasi sebagai Hamba Allah (Anonim)**, **Sembunyikan Nominal**, isi **Pesan & Doa** (beri catatan bahwa kolom ini dienkripsi `AES-256-GCM`), centang persetujuan amanah, lalu lanjut ke **Simulasi Pembayaran** (`QRIS`) → **Halaman Sukses** (`Jazakumullahu Khairan`).

## Menit 3:00 – 5:00 | Dasbor Privasi, Ekspor JSON & Right to be Forgotten
1. Buka `/dasbor-privasi` (**Dasbor Privasi & Amanah Data**).
   - Tunjukkan **Tabel Transparansi Data Tersimpan** (Email ter-mask, Pesan & Doa sebagai `AES-256-GCM Ciphertext`, beserta kolom Alasan Syariah).
   - Klik **Ekspor Data (JSON)** untuk mengunduh salinan data pribadi milik donatur sendiri.
   - Ubah visibilitas donasi dan tunjukkan toast notifikasi sukses.
2. *(Opsional gunakan akun `donatur5@amanahzis.id` agar akun demo utama tetap utuh)* Buka modal **Hapus Akun (Right to be Forgotten)**, jelaskan trade-off pembukuan (`donatur_id = NULL`, baris nominal tetap utuh untuk `Hifz al-Mal`), ketik `HAPUS`, dan tunjukkan redirect ke Beranda dengan toast akun dihapus.

## Menit 5:00 – 7:00 | Back-Office Amil (Masking PII, Dekripsi Doa, Penyaluran Atomik)
1. Login sebagai Amil (`amil1@amanahzis.id` / `AmanahAmil!2026`), otomatis masuk ke `/amil` (**Ringkasan + Grafik Chart.js**).
2. Buka `/amil/transaksi`:
   - Tunjukkan nama/email donatur ter-mask (atau `Hamba Allah`), sementara **Pesan & Doa** berhasil didekripsi khusus untuk Amil penyalur.
   - Verifikasi satu transaksi `pending` dan tunjukkan penolakan wajib `alasan_tolak`.
3. Buka `/amil/penyaluran`:
   - Coba catat penyaluran melebihi saldo kampanye untuk menunjukkan validasi atomik, lalu catat penyaluran valid per kategori `asnaf` (tanpa data pribadi mustahik).
4. Buka `/amil/pengaturan` untuk menunjukkan parameter nisab, harga emas, dan fitrah.

## Menit 7:00 – 9:00 | Back-Office Auditor, Verifikasi Rantai SHA-256 & Pembuktian RBAC
1. Login sebagai Auditor (`auditor@amanahzis.id` / `AmanahAuditor!2026`), otomatis masuk ke `/auditor`.
2. Buka `/auditor/log-aktivitas`:
   - Tunjukkan bahwa seluruh log hanya memuat `actor_pseudonym` (`usr_anon_...`), filter aktor/aksi, dan klik **Verifikasi Integritas Log** (`verifyChain()` → rantai SHA-256 utuh).
3. Buka `/auditor/keuangan-makro` dan `/auditor/staf` (tambah staf baru dan tunjukkan password awal tampil satu kali).
4. **Pembuktian RBAC**: Coba akses `/amil/transaksi` dari sesi Auditor (atau `/auditor` dari sesi Donatur) dan tunjukkan halaman **403 Forbidden** dari server.
