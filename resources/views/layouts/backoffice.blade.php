<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Back-Office — AmanahZis')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $backofficeRole = $role ?? (auth()->user()?->role ?? 'amil');
    $isAuditor = $backofficeRole === 'auditor';
    $activeMenu = $active ?? '';
    $navItems = $isAuditor
        ? [
            ['key' => 'ringkasan', 'label' => 'Ringkasan Audit', 'href' => Route::has('auditor.dashboard') ? route('auditor.dashboard') : '#'],
            ['key' => 'audit-logs', 'label' => 'Log Aktivitas Sistem', 'href' => Route::has('auditor.logs.index') ? route('auditor.logs.index') : '#'],
            ['key' => 'keuangan', 'label' => 'Keuangan Makro', 'href' => Route::has('auditor.finance.index') ? route('auditor.finance.index') : '#'],
            ['key' => 'staf', 'label' => 'Manajemen Staf', 'href' => Route::has('auditor.staff.index') ? route('auditor.staff.index') : '#'],
        ]
        : [
            ['key' => 'ringkasan', 'label' => 'Ringkasan', 'href' => Route::has('amil.dashboard') ? route('amil.dashboard') : '#'],
            ['key' => 'kampanye', 'label' => 'Kampanye', 'href' => Route::has('amil.campaigns.index') ? route('amil.campaigns.index') : '#'],
            ['key' => 'transaksi', 'label' => 'Transaksi Masuk', 'href' => Route::has('amil.transactions.index') ? route('amil.transactions.index') : '#'],
            ['key' => 'penyaluran', 'label' => 'Laporan Penyaluran', 'href' => Route::has('amil.distributions.index') ? route('amil.distributions.index') : '#'],
            ['key' => 'pengaturan', 'label' => 'Pengaturan Zakat', 'href' => Route::has('amil.settings.edit') ? route('amil.settings.edit') : '#'],
        ];
@endphp
<body x-data="{ sidebarOpen: false }" class="min-h-full bg-surface text-ink font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-ink/50 lg:hidden"
            aria-hidden="true"
        ></div>

        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-primary-dark text-white border-r border-primary flex flex-col justify-between transition-transform duration-200 lg:static lg:shrink-0"
            aria-label="Sidebar Back-Office"
        >
            <div>
                <div class="px-6 py-5 border-b border-primary flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="size-9 rounded-full bg-accent flex items-center justify-center shrink-0">
                            <img src="{{ asset('assets/icons/brand-shield.svg') }}" width="20" height="20" alt="" class="shrink-0">
                        </span>
                        <div>
                            <div class="text-base font-semibold tracking-[-0.3px] leading-5 text-white">AmanahZis</div>
                            <div class="text-xs text-white/80 leading-4">
                                {{ $isAuditor ? 'Audit & Integritas' : 'Back-Office Amil' }}
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="lg:hidden inline-flex items-center justify-center min-h-9 min-w-9 rounded-btn text-white/85 hover:bg-primary"
                    >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <nav class="px-4 py-5 space-y-1.5" aria-label="Menu Back-Office">
                    @hasSection('sidebar_nav')
                        @yield('sidebar_nav')
                    @else
                        @foreach ($navItems as $item)
                            <a
                                href="{{ $item['href'] }}"
                                class="flex items-center gap-3 px-3.5 py-2.5 rounded-btn text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent {{ $activeMenu === $item['key'] ? 'bg-primary text-white border-l-4 border-accent' : 'text-white/85 hover:bg-primary/60 hover:text-white' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-primary space-y-3">
                <div class="rounded-btn bg-primary/60 border border-primary px-3.5 py-2.5 space-y-1">
                    <div class="font-mono text-xs font-semibold tracking-wider text-accent uppercase">
                        {{ $isAuditor ? 'IMMUTABLE AUDIT' : 'ANTI-TAJASSUS RBAC' }}
                    </div>
                    <div class="text-xs font-medium text-white/90">
                        {{ $isAuditor ? 'Role: Auditor Sistem' : 'Role: Amil Penyalur' }}
                    </div>
                </div>

                @hasSection('sidebar_footer')
                    @yield('sidebar_footer')
                @else
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full px-3.5 py-2 rounded-btn border border-primary text-xs font-semibold text-white/90 hover:bg-primary hover:text-white transition-colors text-left cursor-pointer"
                            >
                                Keluar (Logout)
                            </button>
                        </form>
                    @endauth
                @endif
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="lg:hidden bg-primary-dark text-white border-b border-primary px-4 py-3 flex items-center justify-between gap-3">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    aria-label="Buka menu back-office"
                    class="inline-flex items-center justify-center min-h-10 min-w-10 rounded-btn border border-primary text-white hover:bg-primary"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
                <span class="text-sm font-semibold">AmanahZis Back-Office</span>
                <span class="font-mono text-xs text-accent uppercase">{{ $backofficeRole }}</span>
            </header>

            <main class="flex-1 px-4 sm:px-8 py-6 sm:py-8">
                <div class="max-w-container mx-auto space-y-8">
                    @hasSection('heading')
                        <div class="border-b border-surface-border pb-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                            <div class="space-y-1">
                                @hasSection('eyebrow')
                                    <p class="text-xs font-medium text-privacy tracking-[0.02px]">@yield('eyebrow')</p>
                                @endif
                                <h1 class="text-2xl sm:text-3xl font-bold tracking-[-0.02px] text-ink">
                                    @yield('heading')
                                </h1>
                                @hasSection('subtitle')
                                    <p class="text-sm text-ink-muted">@yield('subtitle')</p>
                                @endif
                            </div>
                            @hasSection('actions')
                                <div class="shrink-0">@yield('actions')</div>
                            @endif
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>

            <footer class="bg-white border-t border-surface-border px-4 sm:px-8 py-4">
                <div class="max-w-container mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <span class="text-xs text-ink-muted">
                        AmanahZis Back-Office — Etika Islam &amp; Anti-Tajassus
                    </span>
                    <span class="font-mono text-xs font-medium text-privacy">
                        {{ $isAuditor ? 'SHA-256 TAMPER-EVIDENT AUDIT' : 'RBAC · AES-256-GCM' }}
                    </span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
