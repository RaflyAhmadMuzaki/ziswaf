<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Donasi {{ $donation->payment_ref }} — AmanahZis</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-surface text-ink font-sans p-6 sm:p-10 print:bg-white print:p-0">
    <div class="max-w-xl mx-auto bg-white border border-surface-border rounded-card p-8 space-y-6 print:border-0 print:shadow-none">
        <div class="flex items-start justify-between border-b border-surface-border pb-4">
            <div>
                <h1 class="text-xl font-bold text-ink">AmanahZis — Bukti Pencatatan Donasi</h1>
                <p class="text-xs text-ink-muted">Arsitektur Privacy-First &amp; Etika Islam</p>
            </div>
            <span class="font-mono text-xs text-privacy font-medium">AES-256-GCM</span>
        </div>

        <dl class="space-y-3 text-sm">
            <div class="flex justify-between gap-4">
                <dt class="text-ink-muted">Referensi Transaksi</dt>
                <dd class="font-mono font-semibold text-ink">{{ $donation->payment_ref }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-muted">Tanggal</dt>
                <dd class="text-ink">{{ $donation->created_at?->format('d M Y H:i') }} UTC</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-muted">Program</dt>
                <dd class="font-semibold text-ink">{{ $donation->campaign?->judul }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-muted">Identitas Publik</dt>
                <dd class="text-ink">{{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : \App\Support\Masker::maskName($donation->donatur?->nama_enc) }}</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="text-ink-muted">Status</dt>
                <dd class="font-semibold uppercase text-xs">{{ $donation->status }}</dd>
            </div>
            <div class="flex justify-between gap-4 pt-3 border-t border-surface-border">
                <dt class="font-semibold text-ink">Nominal</dt>
                <dd class="text-lg font-bold text-primary">Rp {{ number_format((float) $donation->nominal, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <div class="pt-4 border-t border-surface-border flex items-center justify-between gap-3 print:hidden">
            <a href="{{ route('donatur.privacy') }}" class="text-xs font-semibold text-primary hover:underline">
                &larr; Kembali ke Dasbor Privasi
            </a>
            <button
                type="button"
                onclick="window.print()"
                class="px-4 py-2 rounded-btn bg-primary text-white text-xs font-semibold hover:bg-primary-dark cursor-pointer"
            >
                Cetak / Simpan PDF
            </button>
        </div>
    </div>
</body>
</html>
