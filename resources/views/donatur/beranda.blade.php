@extends('layouts.app')

@section('title', 'AmanahZis — Beranda Kampanye ZISWAF')

@section('navbar')
    <x-navbar-donatur active="kampanye" />
@endsection

@section('content')
    <x-toast />

    <div class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-16 space-y-14">
        @if ($kategori === 'semua')
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <x-badge variant="privacy" :solid="true">Privacy-First &amp; Anti-Tajassus</x-badge>

                    <h1 class="text-3xl sm:text-5xl font-bold tracking-[-0.025px] leading-tight text-ink">
                        Keutamaan Sedekah Rahasia, Terjaga Secara Kriptografis.
                    </h1>

                    <p class="text-base leading-[26px] text-ink-muted max-w-2xl">
                        Tunaikan Zakat, Infak, Sedekah, dan Wakaf dalam keheningan yang amanah. Identitas Anda dianonimkan secara default tanpa pelacakan pihak ketiga.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <x-button variant="accent" :href="route('donasi.create')">
                            Mulai Berdonasi
                        </x-button>
                        <x-button variant="secondary" :href="route('kalkulator')">
                            Kalkulator Zakat
                        </x-button>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white border border-surface-border rounded-card p-6 space-y-5">
                        <div class="flex items-center justify-between border-b border-surface-border pb-4">
                            <span class="font-mono text-xs font-medium text-privacy">PRIVACY-BY-DESIGN</span>
                            <x-badge variant="verified">Amanah Data</x-badge>
                        </div>
                        <div class="space-y-3">
                            <div class="p-4 rounded-btn bg-surface border border-surface-border space-y-1">
                                <div class="text-xs font-semibold text-ink">Enkripsi Level Field</div>
                                <div class="font-mono text-xs text-privacy">AES-256-GCM · Argon2id</div>
                            </div>
                            <div class="p-4 rounded-btn bg-surface border border-surface-border space-y-1">
                                <div class="text-xs font-semibold text-ink">Tanpa NIK &amp; Tanpa Pelacakan</div>
                                <div class="text-xs text-ink-muted">Prinsip data minimization dan larangan tajassus.</div>
                            </div>
                            <div class="p-4 rounded-btn bg-surface border border-surface-border space-y-1">
                                <div class="text-xs font-semibold text-ink">Audit Trail Berantai</div>
                                <div class="font-mono text-xs text-privacy">SHA-256 Append-Only</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="space-y-8">
            <div class="border-b border-surface-border pb-4 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="space-y-1">
                    <h2 class="text-2xl font-semibold tracking-[-0.015px] text-ink">
                        @if ($kategori === 'zakat')
                            Program Kebaikan — Zakat
                        @elseif ($kategori === 'sedekah')
                            Program Kebaikan — Sedekah
                        @elseif ($kategori === 'wakaf')
                            Program Kebaikan — Wakaf
                        @else
                            Program Kebaikan
                        @endif
                    </h2>
                    <p class="text-sm text-ink-muted">
                        @if ($kategori === 'zakat')
                            Penyaluran zakat wajib sesuai 8 asnaf dengan privasi donatur terjaga.
                        @elseif ($kategori === 'sedekah')
                            Berbagi rezeki secara rahasia untuk meringankan beban dhuafa dan lansia.
                        @elseif ($kategori === 'wakaf')
                            Pembangunan aset abadi umat yang dikelola secara transparan dan amanah.
                        @else
                            Pilih kategori ZISWAF untuk menyalurkan amanah Anda.
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Kategori Program">
                    @foreach (['semua' => 'Semua', 'zakat' => 'Zakat', 'sedekah' => 'Sedekah', 'wakaf' => 'Wakaf'] as $key => $label)
                        <a
                            href="{{ $key === 'semua' ? route('home') : route('home', ['kategori' => $key]) }}"
                            class="px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $kategori === $key ? 'bg-primary text-white' : 'bg-white border border-surface-border text-ink-muted hover:text-ink' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if ($kategori === 'zakat')
                <div class="bg-white border border-surface-border rounded-card p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="font-mono text-xs font-medium text-primary uppercase">EDUKASI ZAKAT</div>
                        <p class="text-sm text-ink">Sudahkah harta Anda mencapai Nisab dan Haul?</p>
                    </div>
                    <x-button variant="secondary" size="sm" :href="route('kalkulator')">
                        Hitung Zakat (Kalkulator)
                    </x-button>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8">
                    @if ($campaigns->isEmpty())
                        <x-empty-state
                            title="Kategori Sedang Kosong"
                            description="Belum ada program di kategori ini. Coba lihat program kebaikan lainnya."
                        >
                            <x-slot:action>
                                <x-button variant="primary" :href="route('home')">Lihat Semua Program</x-button>
                            </x-slot:action>
                        </x-empty-state>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($campaigns as $campaign)
                                @php
                                    $terkumpul = (float) ($campaign->terkumpul ?? 0);
                                    $target = max(1, (float) $campaign->target_dana);
                                    $persen = min(100, (int) round(($terkumpul / $target) * 100));
                                @endphp
                                <x-card class="flex flex-col justify-between h-full">
                                    <div class="space-y-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-muted border border-surface-border text-xs font-medium text-primary capitalize">
                                            {{ $campaign->kategori }}
                                        </span>

                                        <div class="space-y-1.5">
                                            <h3 class="text-xl font-semibold tracking-[-0.01px] text-ink">
                                                {{ $campaign->judul }}
                                            </h3>
                                            <p class="text-sm leading-[22px] text-ink-muted line-clamp-3">
                                                {{ $campaign->deskripsi }}
                                            </p>
                                        </div>

                                        <div class="space-y-2 pt-2">
                                            <div class="flex items-center justify-between text-xs font-medium">
                                                <span class="text-ink-muted">Terkumpul</span>
                                                <span class="text-primary">{{ $persen }}%</span>
                                            </div>
                                            <div class="h-2 w-full rounded-full bg-surface-track overflow-hidden">
                                                <div class="h-full rounded-full bg-primary" style="width: {{ $persen }}%"></div>
                                            </div>
                                            <div class="flex items-baseline justify-between text-sm pt-1">
                                                <span class="font-semibold text-ink">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                                                <span class="text-xs text-ink-muted">Target Rp {{ number_format((float) $campaign->target_dana, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <x-slot:footer>
                                        <x-button variant="accent" class="w-full" :href="route('donasi.create', ['campaign_id' => $campaign->id])">
                                            Donasi
                                        </x-button>
                                    </x-slot:footer>
                                </x-card>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="lg:col-span-4">
                    <x-card>
                        <x-slot:header>
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-base font-semibold text-ink">Aktivitas Donasi Terbaru</h3>
                                    <p class="text-xs font-medium text-privacy">Anonim secara default</p>
                                </div>
                                <span class="size-9 rounded-full bg-privacy flex items-center justify-center shrink-0">
                                    <img src="{{ asset('assets/icons/privacy-lock.svg') }}" width="16" height="16" alt="" class="shrink-0">
                                </span>
                            </div>
                        </x-slot:header>

                        @if ($recentDonations->isEmpty())
                            <p class="text-xs text-ink-muted py-4 text-center">
                                Belum ada aktivitas donasi terverifikasi.
                            </p>
                        @else
                            <ul class="divide-y divide-surface-border">
                                @foreach ($recentDonations as $item)
                                    @php
                                        $donorLabel = ($item->is_anonymous || $item->donatur === null)
                                            ? 'Hamba Allah'
                                            : \App\Support\Masker::maskName($item->donatur->nama_enc);
                                    @endphp
                                    <li class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-2.5">
                                        <img src="{{ asset('assets/icons/privacy-eye-off.svg') }}" width="16" height="16" alt="" class="mt-0.5 shrink-0">
                                        <div class="space-y-0.5 min-w-0">
                                            <p class="text-sm text-ink">
                                                @if ($item->hide_amount)
                                                    {{ $donorLabel }} berdonasi (Nominal Disembunyikan)
                                                @else
                                                    {{ $donorLabel }} — Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-ink-muted">
                                                {{ $item->campaign?->judul ?? 'Program ZISWAF' }} · {{ $item->created_at?->diffForHumans() }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </x-card>
                </aside>
            </div>
        </section>
    </div>
@endsection
