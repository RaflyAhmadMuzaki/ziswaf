@extends('layouts.app')

@section('title', 'Daftar Akun — AmanahZis')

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
            <x-card padding="p-6 sm:p-8">
                <div class="space-y-6">
                    <div class="space-y-1.5">
                        <p class="font-mono text-xs font-medium text-primary tracking-wider uppercase">
                            AKSES AMANAH &amp; TERENKRIPSI
                        </p>
                        <h1 class="text-2xl font-bold tracking-[-0.02px] text-ink">
                            Daftar Akun Donatur
                        </h1>
                        <p class="text-sm leading-[22px] text-ink-muted">
                            Identitas Anda dienkripsi dan disamarkan dengan pseudonim otomatis.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 rounded-btn bg-surface-muted p-1 border border-surface-border">
                        <a href="{{ route('login') }}" class="text-center py-2 rounded-[10px] text-xs font-semibold text-ink-muted hover:text-ink transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2 rounded-[10px] text-xs font-semibold bg-white text-ink shadow-xs">
                            Daftar
                        </a>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-4">
                        @csrf

                        <x-input
                            name="nama"
                            type="text"
                            label="Nama Lengkap"
                            placeholder="Ahmad Fauzan"
                            autocomplete="name"
                            :required="true"
                        />

                        <x-input
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="nama@amanah.id"
                            autocomplete="email"
                            :required="true"
                        />

                        <x-input
                            name="password"
                            type="password"
                            label="Kata Sandi"
                            placeholder="Minimal 10 karakter"
                            autocomplete="new-password"
                            helper="Gunakan minimal 10 karakter untuk keamanan akun."
                            :required="true"
                        />

                        <x-input
                            name="password_confirmation"
                            type="password"
                            label="Konfirmasi Kata Sandi"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            :required="true"
                        />

                        <div class="space-y-1.5">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="persetujuan_data"
                                    value="1"
                                    {{ old('persetujuan_data') ? 'checked' : '' }}
                                    class="mt-0.5 size-4 rounded border-surface-border text-primary focus:ring-primary/30"
                                >
                                <span class="text-xs leading-5 text-ink-muted">
                                    Saya menyetujui pengolahan data pribadi dasar (nama &amp; email terenkripsi) untuk keperluan pencatatan amanah ZISWAF tanpa pelacakan pihak ketiga.
                                </span>
                            </label>
                            @error('persetujuan_data')
                                <p role="alert" class="text-xs font-medium text-danger-ink">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <x-button type="submit" variant="primary" class="w-full">
                            Daftar Sekarang
                        </x-button>
                    </form>

                    <div class="pt-4 border-t border-surface-border text-center">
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
