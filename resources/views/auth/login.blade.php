@extends('layouts.app')

@section('title', 'Masuk — AmanahZis')

@section('navbar')
    <header class="bg-primary-dark border-b border-primary text-white">
        <div class="max-w-container mx-auto px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <a href="/" class="inline-flex items-center gap-2.5 rounded-btn focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span class="size-9 rounded-full bg-accent flex items-center justify-center shrink-0">
                    <img src="{{ asset('assets/icons/brand-shield.svg') }}" width="20" height="20" alt="" class="shrink-0">
                </span>
                <span class="text-xl font-semibold tracking-[-0.5px] leading-7 text-white">AmanahZis</span>
            </a>
            <span class="font-mono text-xs font-medium text-accent tracking-wider uppercase">
                PRIVACY-FIRST AUTH
            </span>
        </div>
    </header>
@endsection

@section('content')
    <div class="max-w-container mx-auto px-4 sm:px-8 py-12 sm:py-16 flex flex-col items-center justify-center">
        <div class="w-full max-w-md space-y-4">
            @if ($errors->has('auth') || $errors->has('email'))
                <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-medium flex items-center gap-2.5">
                    <span class="size-2 rounded-full bg-danger shrink-0" aria-hidden="true"></span>
                    <span>{{ $errors->first('auth') ?: $errors->first('email') }}</span>
                </div>
            @endif

            @if (session('success'))
                <div role="status" class="bg-success-soft border border-success-border text-success-ink rounded-card px-4 py-3 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <x-card padding="p-6 sm:p-8">
                <div class="space-y-6">
                    <div class="space-y-1.5">
                        <p class="font-mono text-xs font-medium text-primary tracking-wider uppercase">
                            AKSES AMANAH &amp; TERENKRIPSI
                        </p>
                        <h1 class="text-2xl font-bold tracking-[-0.02px] text-ink">
                            Masuk ke AmanahZis
                        </h1>
                        <p class="text-sm leading-[22px] text-ink-muted">
                            Kelola riwayat sedekah dan kedaulatan data Anda tanpa pelacakan.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 rounded-btn bg-surface-muted p-1 border border-surface-border">
                        <a href="{{ route('login') }}" class="text-center py-2 rounded-[10px] text-xs font-semibold bg-white text-ink shadow-xs">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2 rounded-[10px] text-xs font-semibold text-ink-muted hover:text-ink transition-colors">
                            Daftar
                        </a>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <x-input
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="nama@amanah.id"
                            autocomplete="email"
                            :required="true"
                            :error="''"
                        />

                        <x-input
                            name="password"
                            type="password"
                            label="Kata Sandi"
                            placeholder="••••••••••••"
                            autocomplete="current-password"
                            :required="true"
                        />

                        <x-button type="submit" variant="primary" class="w-full">
                            Masuk
                        </x-button>
                    </form>

                    <div class="pt-4 border-t border-surface-border space-y-3 text-center">
                        <p class="text-xs leading-4 text-ink-muted">
                            Kredensial Anda dilindungi dengan hashing <span class="font-mono text-xs text-privacy">Argon2id</span> sesuai standar Privacy-First.
                        </p>
                        <a href="/" class="inline-block text-xs font-semibold text-primary hover:text-primary-dark underline underline-offset-4">
                            Kembali ke Beranda Kampanye
                        </a>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
@endsection

@section('footer')
    <x-footer badgeText="ARGON2ID · AES-256-GCM" />
@endsection
