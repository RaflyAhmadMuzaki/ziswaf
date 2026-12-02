@extends('layouts.app')

@section('title', 'Kalkulator Zakat — AmanahZis')

@section('navbar')
    <x-navbar-donatur active="kampanye" />
@endsection

@section('content')
    <div
        x-data="{
            tab: 'maal',
            totalHarta: 120000000,
            hutang: 0,
            memenuhiHaul: true,
            nisab: {{ (int) $nisabMaal }},
            jiwa: 1,
            nominalFitrah: {{ (int) $nominalFitrahPerJiwa }},
            get hartaBersih() {
                return Math.max(0, (Number(this.totalHarta) || 0) - (Number(this.hutang) || 0));
            },
            get wajibMaal() {
                return this.hartaBersih >= this.nisab && this.memenuhiHaul;
            },
            get zakatMaal() {
                return this.wajibMaal ? Math.round(this.hartaBersih * 0.025) : 0;
            },
            get alasanBelumWajib() {
                if (this.hartaBersih < this.nisab && !this.memenuhiHaul) {
                    return 'Belum wajib zakat karena harta bersih masih di bawah nisab dan haul 1 tahun belum terpenuhi.';
                }
                if (this.hartaBersih < this.nisab) {
                    return 'Belum wajib zakat karena harta bersih Anda masih di bawah standar nisab 85 gram emas.';
                }
                return 'Belum wajib zakat karena kepemilikan harta belum genap 1 tahun penuh (haul).';
            },
            get totalFitrah() {
                return Math.max(1, Number(this.jiwa) || 1) * this.nominalFitrah;
            },
            formatRupiah(n) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
            }
        }"
        class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-16 flex justify-center"
    >
        <div class="w-full max-w-xl space-y-6">
            <div class="space-y-2">
                <x-badge variant="privacy" :monospace="true">Perhitungan Lokal (Tanpa Pelacakan)</x-badge>
                <h1 class="text-3xl font-bold tracking-[-0.02px] text-ink">Kalkulator Zakat</h1>
                <p class="text-sm text-ink-muted">
                    Seluruh angka dihitung langsung di browser Anda dan tidak pernah disimpan ke database.
                </p>
            </div>

            <div class="grid grid-cols-2 rounded-btn bg-surface-muted p-1 border border-surface-border">
                <button
                    type="button"
                    @click="tab = 'maal'"
                    :class="tab === 'maal' ? 'bg-white text-ink shadow-xs' : 'text-ink-muted hover:text-ink'"
                    class="py-2 rounded-[10px] text-xs font-semibold transition-colors cursor-pointer"
                >
                    Zakat Maal
                </button>
                <button
                    type="button"
                    @click="tab = 'fitrah'"
                    :class="tab === 'fitrah' ? 'bg-white text-ink shadow-xs' : 'text-ink-muted hover:text-ink'"
                    class="py-2 rounded-[10px] text-xs font-semibold transition-colors cursor-pointer"
                >
                    Zakat Fitrah
                </button>
            </div>

            <x-card padding="p-6 sm:p-8">
                <div x-show="tab === 'maal'" class="space-y-5">
                    <div class="space-y-2">
                        <label for="calc-harta" class="block text-xs font-medium text-ink-muted">Total Harta (Rp)</label>
                        <input
                            id="calc-harta"
                            type="number"
                            min="0"
                            step="1000"
                            x-model.number="totalHarta"
                            class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm font-mono text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>

                    <div class="space-y-2">
                        <label for="calc-hutang" class="block text-xs font-medium text-ink-muted">Hutang Jatuh Tempo (Rp)</label>
                        <input
                            id="calc-hutang"
                            type="number"
                            min="0"
                            step="1000"
                            x-model.number="hutang"
                            class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm font-mono text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>

                    <div class="p-4 rounded-btn bg-surface border border-surface-border flex items-center justify-between gap-4">
                        <div>
                            <div class="text-xs font-medium text-ink-muted">Standar Nisab Saat Ini (85 gr Emas)</div>
                            <div class="font-mono text-sm font-semibold text-ink mt-0.5">
                                Rp {{ number_format($nisabMaal, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-medium text-ink-muted">Harta Bersih</div>
                            <div class="font-mono text-sm font-semibold text-primary mt-0.5" x-text="formatRupiah(hartaBersih)"></div>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input
                            type="checkbox"
                            x-model="memenuhiHaul"
                            class="mt-0.5 size-4 rounded border-surface-border text-primary focus:ring-primary/30"
                        >
                        <span class="text-sm text-ink">
                            <span class="font-semibold">Memenuhi Haul (&ge; 1 Tahun)</span>
                            <span class="block text-xs text-ink-muted">Harta telah dimiliki selama satu tahun penuh.</span>
                        </span>
                    </label>

                    <div class="p-5 rounded-card border" :class="wajibMaal ? 'bg-success-soft border-success-border' : 'bg-surface border-surface-border'">
                        <template x-if="wajibMaal">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-success-ink">Kewajiban Zakat (2,5%)</span>
                                    <x-badge variant="verified">Wajib Zakat</x-badge>
                                </div>
                                <div class="text-2xl font-bold text-success-ink" x-text="formatRupiah(zakatMaal)"></div>
                            </div>
                        </template>
                        <template x-if="!wajibMaal">
                            <div class="space-y-1.5">
                                <div class="text-xs font-semibold text-ink">Belum Wajib Zakat Maal</div>
                                <p class="text-xs leading-5 text-ink-muted" x-text="alasanBelumWajib"></p>
                            </div>
                        </template>
                    </div>

                    <a
                        :href="`{{ route('donasi.create', ['kategori' => 'zakat']) }}&nominal=${zakatMaal > 0 ? zakatMaal : 50000}`"
                        class="w-full inline-flex items-center justify-center min-h-11 px-6 py-3 rounded-btn bg-accent text-ink text-sm font-semibold hover:bg-accent-hover transition-colors"
                    >
                        Tunaikan Zakat Sekarang
                    </a>
                </div>

                <div x-show="tab === 'fitrah'" x-cloak class="space-y-5">
                    <div class="space-y-2">
                        <label for="calc-jiwa" class="block text-xs font-medium text-ink-muted">Jumlah Jiwa</label>
                        <input
                            id="calc-jiwa"
                            type="number"
                            min="1"
                            step="1"
                            x-model.number="jiwa"
                            class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm font-mono text-ink focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>

                    <div class="p-4 rounded-btn bg-surface border border-surface-border flex items-center justify-between">
                        <span class="text-xs font-medium text-ink-muted">Nominal Fitrah per Jiwa</span>
                        <span class="font-mono text-sm font-semibold text-ink">
                            Rp {{ number_format($nominalFitrahPerJiwa, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="p-5 rounded-card bg-success-soft border border-success-border space-y-1">
                        <span class="text-xs font-semibold text-success-ink">Total Zakat Fitrah</span>
                        <div class="text-2xl font-bold text-success-ink" x-text="formatRupiah(totalFitrah)"></div>
                    </div>

                    <a
                        :href="`{{ route('donasi.create', ['kategori' => 'zakat']) }}&nominal=${totalFitrah}`"
                        class="w-full inline-flex items-center justify-center min-h-11 px-6 py-3 rounded-btn bg-accent text-ink text-sm font-semibold hover:bg-accent-hover transition-colors"
                    >
                        Tunaikan Zakat Fitrah
                    </a>
                </div>
            </x-card>
        </div>
    </div>
@endsection
