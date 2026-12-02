@extends('layouts.app')

@section('title', 'Preview Komponen UI — AmanahZis')

@section('navbar')
    <x-navbar-donatur active="privasi" brandHref="/dev/components" kampanyeHref="#buttons" privasiHref="#table" />
@endsection

@section('content')
    <div class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-16 space-y-12">
        <section class="border-b border-surface-border pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2">
                <x-badge variant="privacy" :solid="true">Design System Preview</x-badge>
                <h1 class="text-3xl font-bold tracking-[-0.02px] text-ink">
                    Komponen UI AmanahZis
                </h1>
                <p class="text-sm text-ink-muted max-w-2xl">
                    Katalog komponen Blade &amp; token Tailwind CSS yang diekstrak dari Figma dengan standar kontras WCAG AA dan indikator keamanan <span class="font-mono text-xs text-privacy font-medium">AES-256-GCM</span>.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <x-button variant="primary" data-toast-trigger="preview-toast" data-toast-text="Preferensi privasi berhasil disimpan secara otomatis">
                    <img src="{{ asset('assets/icons/toast-check.svg') }}" width="16" height="16" alt="" class="shrink-0 brightness-0 invert">
                    Uji Toast
                </x-button>
                <x-button variant="danger" data-modal-open="preview-danger-modal">
                    Uji Modal Hapus
                </x-button>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Token Warna &amp; Tipografi</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4">
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-primary"></div>
                    <p class="text-xs font-semibold text-ink">Primary</p>
                    <p class="font-mono text-xs text-ink-muted">#0F5D4A</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-primary-dark"></div>
                    <p class="text-xs font-semibold text-ink">Primary Dark</p>
                    <p class="font-mono text-xs text-ink-muted">#0A3F33</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-accent"></div>
                    <p class="text-xs font-semibold text-ink">Accent</p>
                    <p class="font-mono text-xs text-ink-muted">#C8963E</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-surface border border-surface-border"></div>
                    <p class="text-xs font-semibold text-ink">Surface</p>
                    <p class="font-mono text-xs text-ink-muted">#F7F5EF</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-ink"></div>
                    <p class="text-xs font-semibold text-ink">Ink Utama</p>
                    <p class="font-mono text-xs text-ink-muted">#1F2A27</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-danger"></div>
                    <p class="text-xs font-semibold text-ink">Danger</p>
                    <p class="font-mono text-xs text-ink-muted">#B3372F</p>
                </div>
                <div class="bg-white border border-surface-border rounded-card p-3 space-y-2">
                    <div class="h-12 rounded-btn bg-privacy"></div>
                    <p class="text-xs font-semibold text-ink">Privacy</p>
                    <p class="font-mono text-xs text-ink-muted">#2C6E9B</p>
                </div>
            </div>
        </section>

        <section id="buttons" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-card title="Button &amp; Badge" subtitle="Varian tombol dan status verifikasi">
                <div class="space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <x-button variant="primary">
                            <img src="{{ asset('assets/icons/download.svg') }}" width="16" height="16" alt="" class="shrink-0">
                            Ekspor Data (JSON)
                        </x-button>
                        <x-button variant="secondary">
                            <img src="{{ asset('assets/icons/file-pdf.svg') }}" width="14" height="14" alt="" class="shrink-0">
                            Unduh PDF
                        </x-button>
                        <x-button variant="danger">Hapus Akun</x-button>
                        <x-button variant="accent">Mulai Berdonasi</x-button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-surface-border">
                        <x-badge variant="pending">Menunggu Verifikasi</x-badge>
                        <x-badge variant="verified">Terverifikasi</x-badge>
                        <x-badge variant="rejected">Ditolak</x-badge>
                        <x-badge variant="privacy" :monospace="true">AES-256-GCM</x-badge>
                        <x-badge variant="privacy" :solid="true">Privacy-First &amp; Anti-Tajassus</x-badge>
                    </div>
                </div>
            </x-card>

            <x-card title="Form Input" subtitle="Mendukung label, helper text, error validation, dan mode monospace" :highlighted="true">
                <div class="space-y-4">
                    <x-input
                        name="nominal"
                        label="Nominal Donasi (IDR)"
                        placeholder="Contoh: 250000"
                        helper="Minimal sedekah Rp 10.000. Identitas disamarkan secara default."
                    />
                    <x-input
                        name="pseudonym"
                        label="Pseudonym Publik"
                        value="hamba_allah_8f2a"
                        :monospace="true"
                        helper="Ditampilkan pada feed publik menggunakan font monospace."
                    />
                    <x-input
                        name="konfirmasi"
                        label="Konfirmasi Hapus"
                        value="HAPUS_SALAH"
                        :monospace="true"
                        error="Teks konfirmasi harus persis bertuliskan HAPUS."
                    />
                </div>
            </x-card>
        </section>

        <section id="table" class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Komponen Tabel</h2>
                <span class="font-mono text-xs text-privacy">AES-256-GCM Ciphertext</span>
            </div>

            <x-table>
                <x-slot:head>
                    <x-table.th>Tanggal</x-table.th>
                    <x-table.th>Program &amp; Pseudonym</x-table.th>
                    <x-table.th>Nominal</x-table.th>
                    <x-table.th>Status</x-table.th>
                    <x-table.th align="right">Aksi</x-table.th>
                </x-slot:head>

                <x-table.tr>
                    <x-table.td>24 Nov 2026</x-table.td>
                    <x-table.td>
                        <div class="font-semibold text-ink">Bantuan Pembangunan Masjid</div>
                        <div class="font-mono text-xs text-privacy mt-0.5">anon_7f9a2c · Hamba Allah</div>
                    </x-table.td>
                    <x-table.td class="font-semibold text-primary">Rp 500.000</x-table.td>
                    <x-table.td>
                        <x-badge variant="verified">Terverifikasi</x-badge>
                    </x-table.td>
                    <x-table.td align="right">
                        <x-button variant="secondary" size="sm">
                            <img src="{{ asset('assets/icons/file-pdf.svg') }}" width="14" height="14" alt="" class="shrink-0">
                            Unduh PDF
                        </x-button>
                    </x-table.td>
                </x-table.tr>

                <x-table.tr>
                    <x-table.td>12 Nov 2026</x-table.td>
                    <x-table.td>
                        <div class="font-semibold text-ink">Beasiswa Yatim</div>
                        <div class="font-mono text-xs text-privacy mt-0.5">AES-256-GCM Ciphertext</div>
                    </x-table.td>
                    <x-table.td class="font-semibold text-primary">Rp 400.000</x-table.td>
                    <x-table.td>
                        <x-badge variant="pending">Pending</x-badge>
                    </x-table.td>
                    <x-table.td align="right">
                        <x-button variant="secondary" size="sm" data-modal-open="preview-info-modal">Detail</x-button>
                    </x-table.td>
                </x-table.tr>

                <x-table.tr>
                    <x-table.td>03 Nov 2026</x-table.td>
                    <x-table.td>
                        <div class="font-semibold text-ink">Pangan Dhuafa &amp; Lansia</div>
                        <div class="inline-flex items-center gap-1 font-mono text-xs text-privacy mt-0.5">
                            <img src="{{ asset('assets/icons/privacy-eye-off.svg') }}" width="14" height="14" alt="" class="shrink-0">
                            Nominal Disembunyikan
                        </div>
                    </x-table.td>
                    <x-table.td class="font-mono text-xs text-ink-muted">HIDDEN</x-table.td>
                    <x-table.td>
                        <x-badge variant="rejected">Dibatalkan</x-badge>
                    </x-table.td>
                    <x-table.td align="right">
                        <x-button variant="secondary" size="sm">Arsip</x-button>
                    </x-table.td>
                </x-table.tr>
            </x-table>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Stat Card (Back-Office)</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-stat-card
                    label="Total Dana Terkumpul"
                    value="Rp 229.800.000"
                    note="+18% dibanding bulan lalu"
                    tone="primary"
                />
                <x-stat-card
                    label="Status Kriptografi"
                    value="AES-256-GCM"
                    note="Rotasi kunci terjaga"
                    tone="privacy"
                    :monospaceNote="true"
                />
                <x-stat-card
                    label="Akses Tidak Sah Diblokir"
                    value="14 Percobaan"
                    note="Seluruhnya ditolak oleh RBAC"
                    tone="danger"
                />
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Preview Sidebar Back-Office</h2>
            <div class="border border-surface-border rounded-card overflow-hidden grid grid-cols-1 md:grid-cols-4 bg-surface">
                <div class="bg-primary-dark text-white p-5 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2.5">
                            <span class="size-8 rounded-full bg-accent flex items-center justify-center shrink-0">
                                <img src="{{ asset('assets/icons/brand-shield.svg') }}" width="16" height="16" alt="" class="shrink-0">
                            </span>
                            <span class="text-sm font-semibold">Back-Office Amil</span>
                        </div>
                        <div class="space-y-1 text-xs font-semibold">
                            <div class="px-3 py-2 rounded-btn bg-primary border-l-4 border-accent text-white">Ringkasan</div>
                            <div class="px-3 py-2 rounded-btn text-white/80">Kampanye</div>
                            <div class="px-3 py-2 rounded-btn text-white/80">Transaksi Masuk</div>
                            <div class="px-3 py-2 rounded-btn text-white/80">Laporan Penyaluran</div>
                        </div>
                    </div>
                    <div class="rounded-btn bg-primary/60 border border-primary px-3 py-2 space-y-0.5">
                        <div class="font-mono text-[11px] font-semibold text-accent uppercase">ANTI-TAJASSUS RBAC</div>
                        <div class="text-xs text-white/90">Role: Amil Penyalur</div>
                    </div>
                </div>
                <div class="md:col-span-3 p-6 flex flex-col justify-center gap-2">
                    <span class="font-mono text-xs text-privacy">layouts/backoffice.blade.php</span>
                    <h3 class="text-lg font-semibold text-ink">Shell Sidebar Hijau Tua &amp; Badge Peran</h3>
                    <p class="text-sm text-ink-muted">Mendukung peran Amil Penyalur dan Auditor Sistem secara responsif dengan Alpine.js.</p>
                </div>
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Empty State</h2>
            <x-empty-state
                title="Belum ada riwayat donasi"
                description="Semua transaksi Anda nantinya akan dicatat secara terenkripsi dan identitas publik disamarkan secara default."
            >
                <x-slot:action>
                    <x-button variant="primary" href="#buttons">Jelajahi Kampanye</x-button>
                </x-slot:action>
            </x-empty-state>
        </section>
    </div>

    <x-toast id="preview-toast" message="Preferensi privasi berhasil disimpan secara otomatis" :show="false" />

    <x-modal
        id="preview-danger-modal"
        variant="danger"
        title="Hapus Akun (Right to be Forgotten)"
        subtitle="Tindakan destruktif & tidak dapat dibatalkan"
    >
        <p>
            Semua identitas pribadi Anda akan dihapus secara permanen dan <strong class="text-ink font-semibold">seluruh riwayat donasi sebelumnya akan dianonimkan</strong> menjadi "Hamba Allah". Ketik <span class="font-mono text-xs font-bold text-ink">HAPUS</span> untuk mengonfirmasi.
        </p>
        <div class="mt-4">
            <x-input
                name="confirm_delete_preview"
                label='Ketik "HAPUS" secara manual'
                placeholder="HAPUS"
                :monospace="true"
            />
        </div>
        <x-slot:footer>
            <x-button variant="secondary" data-modal-close>Batal</x-button>
            <x-button variant="danger" data-modal-close data-toast-trigger="preview-toast" data-toast-text="Simulasi konfirmasi modal dijalankan">
                Hapus &amp; Anonimkan Akun Saya
            </x-button>
        </x-slot:footer>
    </x-modal>

    <x-modal
        id="preview-info-modal"
        title="Detail Perlindungan Kriptografis"
        subtitle="Enkripsi payload pesan & doa"
    >
        <p>
            Pesan dan doa donatur dienkripsi dengan <span class="font-mono text-xs text-privacy font-medium">AES-256-GCM</span> sehingga tidak dapat dibaca oleh pihak ketiga maupun auditor makro.
        </p>
        <x-slot:footer>
            <x-button variant="primary" data-modal-close>Tutup</x-button>
        </x-slot:footer>
    </x-modal>
@endsection
