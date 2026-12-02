@extends('layouts.backoffice', ['role' => 'amil', 'active' => 'transaksi'])

@section('title', 'Transaksi Masuk — AmanahZis')
@section('eyebrow', 'Pembuktian Anti-Tajassus & RBAC')
@section('heading', 'Transaksi Masuk Kampanye')
@section('subtitle', 'Verifikasi dana masuk. Identitas donatur disamarkan dan pesan doa didekripsi khusus untuk amil penyalur.')

@section('actions')
    <x-button variant="primary" :href="route('amil.distributions.index')">
        Catat Penyaluran
    </x-button>
@endsection

@section('content')
    <x-toast />

    @if ($errors->any())
        <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card label="Total Kampanye Aktif" :value="$kampanyeAktif . ' Program'" tone="default" />
        <x-stat-card label="Total Zakat Masuk" :value="'Rp ' . number_format($totalZakat, 0, ',', '.')" tone="primary" />
        <x-stat-card label="Total Sedekah / Wakaf" :value="'Rp ' . number_format($totalSedekahWakaf, 0, ',', '.')" tone="privacy" />
    </div>

    @if ($donations->isEmpty())
        <x-empty-state title="Belum ada transaksi donasi" description="Transaksi donatur yang masuk akan tampil di sini untuk diverifikasi." />
    @else
        <x-table>
            <x-slot:head>
                <x-table.th>Ref &amp; Kampanye</x-table.th>
                <x-table.th>Nominal</x-table.th>
                <x-table.th>Donatur (Ter-mask)</x-table.th>
                <x-table.th>Pesan &amp; Doa (Dekripsi Amil)</x-table.th>
                <x-table.th>Status</x-table.th>
                <x-table.th align="right">Aksi</x-table.th>
            </x-slot:head>

            @foreach ($donations as $donation)
                <x-table.tr>
                    <x-table.td>
                        <div class="font-mono text-xs text-privacy">{{ $donation->payment_ref }}</div>
                        <div class="font-semibold text-ink">{{ $donation->campaign?->judul ?? 'Kampanye' }}</div>
                    </x-table.td>
                    <x-table.td class="font-semibold text-primary whitespace-nowrap">
                        Rp {{ number_format((float) $donation->nominal, 0, ',', '.') }}
                    </x-table.td>
                    <x-table.td>
                        @if ($donation->is_anonymous || $donation->donatur === null)
                            <div class="font-semibold text-ink">Hamba Allah</div>
                            <div class="font-mono text-xs text-privacy">Data Pribadi Terkunci</div>
                        @else
                            <div class="font-semibold text-ink">{{ \App\Support\Masker::maskName($donation->donatur->nama_enc) }}</div>
                            <div class="font-mono text-xs text-ink-muted">{{ \App\Support\Masker::maskEmail($donation->donatur->email_enc) }}</div>
                        @endif
                    </x-table.td>
                    <x-table.td>
                        @if ($donation->pesan_doa_enc)
                            <span class="text-xs text-ink">{{ $donation->pesan_doa_enc }}</span>
                        @else
                            <span class="text-xs text-ink-muted">-</span>
                        @endif
                    </x-table.td>
                    <x-table.td>
                        <x-badge :variant="$donation->status">{{ ucfirst($donation->status) }}</x-badge>
                        @if ($donation->alasan_tolak)
                            <div class="text-xs text-danger-ink mt-1">{{ $donation->alasan_tolak }}</div>
                        @endif
                    </x-table.td>
                    <x-table.td align="right">
                        @if ($donation->status === 'pending')
                            <div class="inline-flex items-center gap-2">
                                <form method="POST" action="{{ route('amil.transactions.verify', $donation) }}" class="inline">
                                    @csrf
                                    <x-button type="submit" variant="primary" size="sm">Verifikasi</x-button>
                                </form>
                                <x-button variant="danger" size="sm" data-modal-open="reject-modal-{{ $donation->id }}">
                                    Tolak
                                </x-button>
                            </div>
                        @else
                            <span class="text-xs text-ink-muted">Selesai</span>
                        @endif
                    </x-table.td>
                </x-table.tr>
            @endforeach
        </x-table>

        <div class="pt-2">{{ $donations->links() }}</div>

        @foreach ($donations as $donation)
            @if ($donation->status === 'pending')
                <x-modal id="reject-modal-{{ $donation->id }}" variant="danger" title="Tolak Transaksi Donasi" subtitle="Alasan penolakan wajib diisi untuk audit trail">
                    <form method="POST" action="{{ route('amil.transactions.reject', $donation) }}" class="space-y-4">
                        @csrf
                        <x-input
                            name="alasan_tolak"
                            label="Alasan Penolakan"
                            placeholder="Contoh: Dana transfer belum masuk ke rekening yayasan."
                            :required="true"
                        />
                        <div class="flex justify-end gap-3 pt-2">
                            <x-button variant="secondary" data-modal-close>Batal</x-button>
                            <x-button type="submit" variant="danger">Konfirmasi Tolak</x-button>
                        </div>
                    </form>
                </x-modal>
            @endif
        @endforeach
    @endif
@endsection
