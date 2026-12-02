@extends('layouts.app')

@section('title', 'Form Donasi — AmanahZis')

@section('navbar')
    <header class="bg-primary-dark border-b border-primary text-white">
        <div class="max-w-container mx-auto px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white/90 hover:text-white">
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke Kampanye</span>
            </a>
            <span class="font-mono text-xs font-medium text-accent uppercase">AMANAH DATA</span>
        </div>
    </header>
@endsection

@section('content')
    <div
        x-data="{ nominal: {{ (int) old('nominal', $prefilledNominal ?? 500000) }} }"
        class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-14 flex justify-center"
    >
        <div class="w-full max-w-xl space-y-6">
            @if ($campaigns->isEmpty())
                <x-empty-state
                    title="Belum ada kampanye aktif"
                    description="Saat ini belum ada program kampanye yang terbuka untuk donasi."
                >
                    <x-slot:action>
                        <x-button variant="primary" :href="route('home')">Kembali ke Beranda</x-button>
                    </x-slot:action>
                </x-empty-state>
            @else
                <x-card padding="p-6 sm:p-8">
                    <form method="POST" action="{{ route('donasi.store') }}" class="space-y-6">
                        @csrf

                        <div class="space-y-2">
                            <label for="campaign_id" class="block text-xs font-medium text-ink-muted">Kampanye Terpilih</label>
                            <select
                                id="campaign_id"
                                name="campaign_id"
                                class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm font-semibold text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                                @foreach ($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}" @selected((int) old('campaign_id', $selectedCampaignId) === $campaign->id)>
                                        {{ $campaign->judul }} ({{ ucfirst($campaign->kategori) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('campaign_id')
                                <p role="alert" class="text-xs font-medium text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <div class="text-sm font-semibold text-ink">1. Nominal Donasi</div>
                            <div class="grid grid-cols-3 gap-3">
                                @foreach ([50000 => '50k', 100000 => '100k', 500000 => '500k'] as $amount => $label)
                                    <button
                                        type="button"
                                        @click="nominal = {{ $amount }}"
                                        :class="Number(nominal) === {{ $amount }} ? 'bg-primary text-white border-primary' : 'bg-surface-muted text-ink border-surface-border hover:border-primary'"
                                        class="py-2.5 rounded-btn border text-sm font-semibold transition-colors cursor-pointer"
                                    >
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>

                            <x-input
                                name="nominal"
                                type="number"
                                label="Atau Masukkan Nominal Lain (Rp)"
                                x-model.number="nominal"
                                min="10000"
                                step="1000"
                                :monospace="true"
                                :required="true"
                            />
                        </div>

                        <div class="space-y-3 pt-2 border-t border-surface-border">
                            <div>
                                <div class="text-sm font-semibold text-ink">2. Pengaturan Privasi</div>
                                <p class="text-xs text-ink-muted">Kendalikan visibilitas identitas dan nominal Anda.</p>
                            </div>

                            <label class="flex items-start gap-3 p-3.5 rounded-btn bg-surface border border-surface-border cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="is_anonymous"
                                    value="1"
                                    @checked(old('is_anonymous', true))
                                    class="mt-0.5 size-4 rounded border-surface-border text-primary focus:ring-primary/30"
                                >
                                <span>
                                    <span class="block text-sm font-semibold text-ink">Berdonasi sebagai Hamba Allah (Anonim)</span>
                                    <span class="block text-xs text-ink-muted">Nama Anda disembunyikan dari feed publik secara default.</span>
                                </span>
                            </label>

                            <label class="flex items-start gap-3 p-3.5 rounded-btn bg-surface border border-surface-border cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="hide_amount"
                                    value="1"
                                    @checked(old('hide_amount', false))
                                    class="mt-0.5 size-4 rounded border-surface-border text-primary focus:ring-primary/30"
                                >
                                <span>
                                    <span class="block text-sm font-semibold text-ink">Sembunyikan Nominal di Feed Publik</span>
                                    <span class="block text-xs text-ink-muted">Menampilkan label Nominal Disembunyikan pada aktivitas terbaru.</span>
                                </span>
                            </label>
                        </div>

                        <div class="space-y-2">
                            <label for="pesan_doa" class="block text-xs font-medium text-ink-muted">Pesan &amp; Doa (Opsional)</label>
                            <textarea
                                id="pesan_doa"
                                name="pesan_doa"
                                rows="3"
                                placeholder="Tuliskan doa atau niat amal Anda di sini..."
                                class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink placeholder:text-ink-muted/75 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >{{ old('pesan_doa') }}</textarea>
                            <p class="text-xs text-ink-muted">
                                Pesan Anda dienkripsi (<span class="font-mono text-xs text-privacy">AES-256-GCM</span>) dan hanya bisa dibaca oleh amil penyalur.
                            </p>
                            @error('pesan_doa')
                                <p role="alert" class="text-xs font-medium text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label class="flex items-start gap-2.5 cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="persetujuan_amanah"
                                    value="1"
                                    @checked(old('persetujuan_amanah'))
                                    class="mt-0.5 size-4 rounded border-surface-border text-primary focus:ring-primary/30"
                                >
                                <span class="text-xs leading-5 text-ink-muted">
                                    Saya setuju data saya diproses hanya untuk keperluan transaksi ini sesuai prinsip Amanah Data.
                                </span>
                            </label>
                            @error('persetujuan_amanah')
                                <p role="alert" class="text-xs font-medium text-danger-ink">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-button type="submit" variant="accent" class="w-full">
                            Lanjutkan ke Pembayaran
                        </x-button>
                    </form>
                </x-card>
            @endif
        </div>
    </div>
@endsection
