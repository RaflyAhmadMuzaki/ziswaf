@props([
    'active' => null,
    'brandHref' => null,
    'kampanyeHref' => null,
    'privasiHref' => null,
])

@php
    $resolvedBrandHref = $brandHref ?? (Route::has('home') ? route('home') : '/');
    $resolvedKampanyeHref = $kampanyeHref ?? (Route::has('home') ? route('home') : '/');
    $resolvedPrivasiHref = $privasiHref ?? (Route::has('donatur.privacy') ? route('donatur.privacy') : '#');
@endphp

<header {{ $attributes->merge(['class' => 'bg-primary-dark border-b border-primary text-white']) }}>
    <div class="max-w-container mx-auto px-4 sm:px-8 py-4">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ $resolvedBrandHref }}" class="inline-flex items-center gap-2.5 rounded-btn focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span class="size-9 rounded-full bg-accent flex items-center justify-center shrink-0">
                    <img src="{{ asset('assets/icons/brand-shield.svg') }}" width="20" height="20" alt="" class="shrink-0">
                </span>
                <span class="text-xl font-semibold tracking-[-0.5px] leading-7 text-white">AmanahZis</span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
                <a
                    href="{{ $resolvedKampanyeHref }}"
                    class="text-sm font-semibold leading-5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent {{ $active === 'kampanye' ? 'text-white border-b-2 border-accent pb-1.5 pt-1' : 'text-white/85 hover:text-white py-1' }}"
                >
                    Kampanye
                </a>
                @if (Route::has('transparency.index'))
                    <a
                        href="{{ route('transparency.index') }}"
                        class="text-sm font-semibold leading-5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent {{ $active === 'transparansi' ? 'text-white border-b-2 border-accent pb-1.5 pt-1' : 'text-white/85 hover:text-white py-1' }}"
                    >
                        Transparansi
                    </a>
                @endif
                <a
                    href="{{ $resolvedPrivasiHref }}"
                    class="text-sm font-semibold leading-5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent {{ $active === 'privasi' ? 'text-white border-b-2 border-accent pb-1.5 pt-1' : 'text-white/85 hover:text-white py-1' }}"
                >
                    Dasbor Privasi
                </a>

                @auth
                    <div x-data="{ accountOpen: false }" class="relative">
                        <button
                            type="button"
                            @click="accountOpen = !accountOpen"
                            @click.outside="accountOpen = false"
                            :aria-expanded="accountOpen.toString()"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-btn bg-primary/70 border border-primary text-xs font-semibold text-white hover:bg-primary transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                        >
                            <span>Hamba Allah</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </button>

                        <div
                            x-show="accountOpen"
                            x-cloak
                            class="absolute right-0 mt-2 w-60 rounded-card bg-white border border-surface-border shadow-lg p-3 text-ink z-50 space-y-2"
                        >
                            <div class="px-2 py-1.5 border-b border-surface-border">
                                <div class="text-xs font-semibold text-ink">Hamba Allah</div>
                                <div class="font-mono text-xs text-ink-muted truncate">
                                    {{ \App\Support\Masker::maskEmail(auth()->user()->email_enc) }}
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full text-left px-2 py-2 rounded-btn text-xs font-semibold text-danger-ink hover:bg-danger-soft transition-colors cursor-pointer"
                                >
                                    Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center px-4 py-2 rounded-btn bg-accent text-ink text-xs font-semibold hover:bg-accent-hover transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                        >
                            Masuk
                        </a>
                    @endif
                @endauth

                {{ $actions ?? '' }}
            </nav>

            <button
                type="button"
                data-nav-toggle="mobile-nav-donatur"
                aria-expanded="false"
                aria-controls="mobile-nav-donatur"
                aria-label="Buka menu navigasi"
                class="md:hidden inline-flex items-center justify-center min-h-11 min-w-11 rounded-btn border border-primary text-white hover:bg-primary transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>

        <nav id="mobile-nav-donatur" aria-label="Navigasi Mobile" class="hidden md:hidden pt-4 pb-2 border-t border-primary mt-4 flex flex-col gap-2">
            <a
                href="{{ $resolvedKampanyeHref }}"
                class="px-3 py-2.5 rounded-btn text-sm font-semibold transition-colors {{ $active === 'kampanye' ? 'bg-primary text-white border-l-4 border-accent' : 'text-white/85 hover:bg-primary/60 hover:text-white' }}"
            >
                Kampanye
            </a>
            <a
                href="{{ $resolvedPrivasiHref }}"
                class="px-3 py-2.5 rounded-btn text-sm font-semibold transition-colors {{ $active === 'privasi' ? 'bg-primary text-white border-l-4 border-accent' : 'text-white/85 hover:bg-primary/60 hover:text-white' }}"
            >
                Dasbor Privasi
            </a>
            @auth
                <div class="pt-2 border-t border-primary/70 space-y-2">
                    <div class="px-3 text-xs text-white/80 font-mono">
                        {{ \App\Support\Masker::maskEmail(auth()->user()->email_enc) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2.5 rounded-btn text-sm font-semibold text-white bg-danger hover:bg-danger-ink transition-colors">
                            Keluar (Logout)
                        </button>
                    </form>
                </div>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="px-3 py-2.5 rounded-btn text-sm font-semibold bg-accent text-ink">
                        Masuk
                    </a>
                @endif
            @endauth
        </nav>
    </div>
</header>
