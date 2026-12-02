@extends('layouts.app')

@section('title', 'Simulasi Pembayaran — AmanahZis')

@section('navbar')
    <header class="bg-primary-dark border-b border-primary text-white">
        <div class="max-w-container mx-auto px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('donasi.create', ['campaign_id' => $donation->campaign_id]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white/90 hover:text-white">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Formulir</span>
            </a>
            <span class="font-mono text-xs font-medium text-accent uppercase">AMANAH PAY</span>
        </div>
    </header>
@endsection

@section('content')
    <div x-data="{ metode: 'QRIS' }" class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-14 flex justify-center">
        <div class="w-full max-w-xl space-y-6">
            <div class="space-y-1.5">
                <span class="font-mono text-xs font-medium text-privacy uppercase">GERBANG PEMBAYARAN TERENKRIPSI (SIMULASI)</span>
                <h1 class="text-2xl font-bold text-ink">Selesaikan Pembayaran Amanah</h1>
            </div>

            <x-card padding="p-6 sm:p-8">
                <div class="space-y-6">
                    <div class="p-4 rounded-btn bg-surface border border-surface-border space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2 border-b border-surface-border pb-2">
                            <span class="text-ink-muted">Detail Tagihan</span>
                            <span class="font-mono text-xs text-privacy font-medium">ID: {{ $donation->payment_ref }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-ink-muted">Program Tujuan</span>
                            <span class="font-semibold text-ink text-right">{{ $donation->campaign?->judul }} ({{ ucfirst($donation->campaign?->kategori ?? 'ziswaf') }})</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-ink-muted">Identitas Publik</span>
                            <span class="font-medium text-ink">
                                {{ $donation->is_anonymous ? 'Hamba Allah (Anonim)' : \App\Support\Masker::maskName(auth()->user()->nama_enc) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-2 pt-2 border-t border-surface-border">
                            <span class="font-semibold text-ink">Total Nominal</span>
                            <span class="text-xl font-bold text-primary">Rp {{ number_format((float) $donation->nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('donasi.confirm', $donation) }}" class="space-y-5">
                        @csrf
                        <div class="space-y-3">
                            <div class="text-sm font-semibold text-ink">Pilih Metode Pembayaran</div>

                            @foreach ([
                                'QRIS' => 'Scan QR instan dari semua e-wallet & mobile banking',
                                'Virtual Account' => 'BSI, Bank Mandiri, BCA, & BNI Syariah otomatis',
                                'Transfer Bank' => 'Transfer manual ke rekening khusus yayasan amanah',
                            ] as $method => $desc)
                                <label
                                    :class="metode === '{{ $method }}' ? 'border-primary bg-success-soft/40' : 'border-surface-border bg-white'"
                                    class="flex items-start gap-3 p-4 rounded-btn border cursor-pointer transition-colors"
                                >
                                    <input
                                        type="radio"
                                        name="metode"
                                        value="{{ $method }}"
                                        x-model="metode"
                                        class="mt-0.5 text-primary focus:ring-primary/30"
                                    >
                                    <span>
                                        <span class="block text-sm font-semibold text-ink">{{ $method }}</span>
                                        <span class="block text-xs text-ink-muted">{{ $desc }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div class="p-3.5 rounded-btn bg-surface-muted border border-surface-border flex items-center justify-between">
                            <span class="text-xs text-ink-muted">Kode Referensi Pembayaran</span>
                            <span class="font-mono text-xs font-semibold text-ink" x-text="metode + ' · {{ $donation->payment_ref }}'"></span>
                        </div>

                        <x-button type="submit" variant="primary" class="w-full">
                            Simulasikan Pembayaran Berhasil
                        </x-button>
                    </form>
                </div>
            </x-card>
        </div>
    </div>
@endsection

@section('footer')
    <x-footer badgeText="ZERO-TRACKING GATEWAY" />
@endsection
