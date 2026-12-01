@props([
    'active' => null,
    'brandHref' => '/',
    'kampanyeHref' => '#',
    'privasiHref' => '#',
])

<header {{ $attributes->merge(['class' => 'bg-primary-dark border-b border-primary text-white']) }}>
    <div class="max-w-container mx-auto px-4 sm:px-8 py-4">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ $brandHref }}" class="inline-flex items-center gap-2.5 rounded-btn focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                <span class="size-9 rounded-full bg-accent flex items-center justify-center shrink-0">
                    <img src="{{ asset('assets/icons/brand-shield.svg') }}" width="20" height="20" alt="" class="shrink-0">
                </span>
                <span class="text-xl font-semibold tracking-[-0.5px] leading-7 text-white">AmanahZis</span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-6">
                <a
                    href="{{ $kampanyeHref }}"
                    class="text-sm font-semibold leading-5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent {{ $active === 'kampanye' ? 'text-white border-b-2 border-accent pb-1.5 pt-1' : 'text-white/85 hover:text-white py-1' }}"
                >
                    Kampanye
                </a>
                <a
                    href="{{ $privasiHref }}"
                    class="text-sm font-semibold leading-5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent {{ $active === 'privasi' ? 'text-white border-b-2 border-accent pb-1.5 pt-1' : 'text-white/85 hover:text-white py-1' }}"
                >
                    Dasbor Privasi
                </a>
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
                href="{{ $kampanyeHref }}"
                class="px-3 py-2.5 rounded-btn text-sm font-semibold transition-colors {{ $active === 'kampanye' ? 'bg-primary text-white border-l-4 border-accent' : 'text-white/85 hover:bg-primary/60 hover:text-white' }}"
            >
                Kampanye
            </a>
            <a
                href="{{ $privasiHref }}"
                class="px-3 py-2.5 rounded-btn text-sm font-semibold transition-colors {{ $active === 'privasi' ? 'bg-primary text-white border-l-4 border-accent' : 'text-white/85 hover:bg-primary/60 hover:text-white' }}"
            >
                Dasbor Privasi
            </a>
            @if (isset($actions))
                <div class="pt-2 border-t border-primary/70">
                    {{ $actions }}
                </div>
            @endif
        </nav>
    </div>
</header>
