@extends('layouts.app')

@section('title', 'Dasbor Privasi — AmanahZis')

@section('navbar')
    <x-navbar-donatur active="privasi" />
@endsection

@section('content')
    <x-toast />

    <div class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-16 space-y-10">
        <section class="border-b border-surface-border pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-privacy">
                    <img src="{{ asset('assets/icons/privacy-lock.svg') }}" width="14" height="14" alt="" class="shrink-0 brightness-0 opacity-70">
                    <span>Kedaulatan Data Pengguna</span>
                </div>
                <h1 class="text-3xl font-bold tracking-[-0.02px] text-ink">
                    Dasbor Privasi &amp; Amanah Data
                </h1>
                <p class="text-sm leading-[22px] text-ink-muted max-w-xl">
                    Transparansi penuh atas data yang tercatat, hak ekspor portabilitas, serta penghapusan identitas permanen.
                </p>
            </div>

            <form method="POST" action="{{ route('donatur.privacy.export') }}">
                @csrf
                <x-button type="submit" variant="primary">
                    <img src="{{ asset('assets/icons/download.svg') }}" width="16" height="16" alt="" class="shrink-0">
                    Ekspor Data (JSON)
                </x-button>
            </form>
        </section>

        <section class="space-y-4">
            <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Transparansi Data Tersimpan</h2>

            <x-table>
                <x-slot:head>
                    <x-table.th>Kategori</x-table.th>
                    <x-table.th>Data Tersimpan</x-table.th>
                    <x-table.th>Alasan Syariah</x-table.th>
                </x-slot:head>

                <x-table.tr>
                    <x-table.td class="font-semibold">Email</x-table.td>
                    <x-table.td>{{ \App\Support\Masker::maskEmail($user->email_enc) }} (Terenkripsi)</x-table.td>
                    <x-table.td>Bukti sah transaksi &amp; pemulihan akun (Hifz al-Irdh)</x-table.td>
                </x-table.tr>

                <x-table.tr>
                    <x-table.td class="font-semibold">Status Donasi</x-table.td>
                    <x-table.td>{{ $donations->count() }} Transaksi · Rp {{ number_format($totalNominal, 0, ',', '.') }}</x-table.td>
                    <x-table.td>Disimpan sebagai Hifz al-Mal / pencatatan harta</x-table.td>
                </x-table.tr>

                <x-table.tr>
                    <x-table.td class="font-semibold">Pesan &amp; Doa</x-table.td>
                    <x-table.td class="font-mono text-xs text-privacy font-medium">AES-256-GCM Ciphertext</x-table.td>
                    <x-table.td>Hanya dapat didekripsi oleh amil penyalur</x-table.td>
                </x-table.tr>
            </x-table>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold tracking-[-0.01px] text-ink">Riwayat Donasi Saya</h2>
                <span class="text-xs font-medium text-ink-muted">{{ $verifiedCount }} Transaksi Terverifikasi</span>
            </div>

            @if ($donations->isEmpty())
                <x-empty-state
                    title="Belum ada riwayat donasi"
                    description="Semua donasi Anda akan dicatat secara amanah dengan kontrol visibilitas penuh."
                >
                    <x-slot:action>
                        <x-button variant="accent" :href="route('donasi.create')">Mulai Berdonasi</x-button>
                    </x-slot:action>
                </x-empty-state>
            @else
                <x-table>
                    <x-slot:head>
                        <x-table.th>Tanggal</x-table.th>
                        <x-table.th>Nama Kampanye</x-table.th>
                        <x-table.th>Nominal</x-table.th>
                        <x-table.th>Status &amp; Visibilitas</x-table.th>
                        <x-table.th align="right">Aksi</x-table.th>
                    </x-slot:head>

                    @foreach ($donations as $donation)
                        <x-table.tr>
                            <x-table.td class="whitespace-nowrap">{{ $donation->created_at?->format('d M Y') }}</x-table.td>
                            <x-table.td class="font-semibold">{{ $donation->campaign?->judul ?? 'Kampanye' }}</x-table.td>
                            <x-table.td class="font-semibold text-primary whitespace-nowrap">
                                Rp {{ number_format((float) $donation->nominal, 0, ',', '.') }}
                            </x-table.td>
                            <x-table.td>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge :variant="$donation->status">{{ ucfirst($donation->status) }}</x-badge>
                                    <form method="POST" action="{{ route('donatur.privacy.visibility', $donation) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_anonymous" value="{{ $donation->is_anonymous ? '0' : '1' }}">
                                        <input type="hidden" name="hide_amount" value="{{ $donation->hide_amount ? '1' : '0' }}">
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs font-medium text-privacy hover:underline cursor-pointer">
                                            <img src="{{ asset('assets/icons/privacy-eye-off.svg') }}" width="14" height="14" alt="" class="shrink-0">
                                            {{ $donation->is_anonymous ? 'Anonim / Hamba Allah' : 'Tampil Masking' }}
                                            @if ($donation->hide_amount)
                                                (Nominal Disembunyikan)
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            </x-table.td>
                            <x-table.td align="right">
                                <x-button variant="secondary" size="sm" :href="route('donasi.receipt', $donation)">
                                    <img src="{{ asset('assets/icons/file-pdf.svg') }}" width="14" height="14" alt="" class="shrink-0">
                                    Unduh PDF
                                </x-button>
                            </x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table>
            @endif
        </section>

        <section class="pt-4">
            <x-card class="border-danger/60">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <h2 class="text-lg font-semibold text-ink">Hapus Akun (Right to be Forgotten)</h2>
                        <p class="text-sm text-ink-muted max-w-2xl">
                            Identitas pribadi (nama, email, dan pesan doa) akan dihapus permanen. Baris transaksi keuangan tetap dipertahankan secara anonim (<span class="font-mono text-xs text-privacy">donatur_id = NULL</span>) demi integritas pembukuan zakat/sedekah (<span class="font-semibold">Hifz al-Mal</span>).
                        </p>
                    </div>
                    <x-button variant="danger" data-modal-open="delete-account-modal">
                        Hapus Akun
                    </x-button>
                </div>
            </x-card>
        </section>
    </div>

    <x-modal
        id="delete-account-modal"
        variant="danger"
        title="Hapus Akun (Right to be Forgotten)"
        subtitle="Tindakan destruktif & tidak dapat dibatalkan"
        :open="$errors->has('konfirmasi')"
    >
        <form method="POST" action="{{ route('donatur.privacy.delete') }}" class="space-y-4">
            @csrf
            <p class="text-sm text-ink-muted">
                Semua identitas pribadi Anda akan dihapus secara permanen dan <strong class="font-semibold text-ink">seluruh riwayat donasi sebelumnya akan dianonimkan</strong> menjadi "Hamba Allah". Baris nominal tetap disimpan tanpa identitas untuk menjaga amanah pembukuan. Ketik <span class="font-mono text-xs font-bold text-ink">HAPUS</span> untuk mengonfirmasi.
            </p>

            <x-input
                name="konfirmasi"
                label='Ketik "HAPUS" secara manual'
                placeholder="HAPUS"
                :monospace="true"
                :required="true"
            />

            <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                <x-button variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="danger">Hapus &amp; Anonimkan Akun Saya</x-button>
            </div>
        </form>
    </x-modal>
@endsection
