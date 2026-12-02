@extends('layouts.app')

@section('title', 'Donasi Dicatat — AmanahZis')

@section('navbar')
    <x-navbar-donatur active="kampanye" />
@endsection

@section('content')
    <div class="max-w-container mx-auto px-4 sm:px-8 py-14 sm:py-20 flex justify-center">
        <div class="w-full max-w-lg">
            <x-card padding="p-8" class="text-center space-y-6">
                <div class="mx-auto size-14 rounded-full bg-success-soft border border-success-border flex items-center justify-center">
                    <img src="{{ asset('assets/icons/toast-check.svg') }}" width="24" height="24" alt="" class="shrink-0">
                </div>

                <div class="space-y-2">
                    <x-badge variant="pending">Menunggu Verifikasi Amil</x-badge>
                    <h1 class="text-2xl font-bold text-ink pt-1">Jazakumullahu Khairan.</h1>
                    <p class="text-sm leading-[22px] text-ink-muted">
                        "Semoga Allah memberikan pahala atas apa yang engkau berikan, menjadikannya penyuci bagimu, dan melimpahkan berkah pada harta yang tersisa."
                    </p>
                </div>

                <div class="p-4 rounded-btn bg-surface border border-surface-border text-left text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Referensi</span>
                        <span class="font-mono font-semibold text-ink">{{ $donation->payment_ref }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Program</span>
                        <span class="font-semibold text-ink">{{ $donation->campaign?->judul }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-ink-muted">Nominal</span>
                        <span class="font-semibold text-primary">Rp {{ number_format((float) $donation->nominal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
                    <x-button variant="secondary" :href="route('donasi.receipt', $donation)">
                        <img src="{{ asset('assets/icons/file-pdf.svg') }}" width="14" height="14" alt="" class="shrink-0">
                        Unduh Bukti Donasi (PDF)
                    </x-button>
                    <x-button variant="primary" :href="route('home')">
                        Kembali ke Beranda
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>
@endsection
