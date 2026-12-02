@extends('layouts.backoffice', ['role' => 'amil', 'active' => 'kampanye'])

@section('title', 'Manajemen Kampanye — AmanahZis')
@section('eyebrow', 'Manajemen Program ZISWAF')
@section('heading', 'Daftar Program Kampanye')
@section('subtitle', 'Kelola target penghimpunan, status aktivasi, dan kesiapan penyaluran tiap program kebaikan.')

@section('actions')
    <x-button variant="primary" data-modal-open="create-campaign-modal">
        Tambah Kampanye Baru
    </x-button>
@endsection

@section('content')
    <x-toast />

    @if ($errors->any())
        <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($campaigns->isEmpty())
        <x-empty-state
            title="Belum ada program kampanye"
            description="Tambahkan program Zakat, Sedekah, atau Wakaf untuk mulai menghimpun amanah."
        >
            <x-slot:action>
                <x-button variant="primary" data-modal-open="create-campaign-modal">Tambah Kampanye Baru</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <x-table>
            <x-slot:head>
                <x-table.th>Judul &amp; Kategori</x-table.th>
                <x-table.th>Target</x-table.th>
                <x-table.th>Terkumpul</x-table.th>
                <x-table.th>Status</x-table.th>
                <x-table.th align="right">Aksi</x-table.th>
            </x-slot:head>

            @foreach ($campaigns as $campaign)
                @php
                    $terkumpul = (float) ($campaign->terkumpul ?? 0);
                    $target = max(1, (float) $campaign->target_dana);
                    $persen = min(100, (int) round(($terkumpul / $target) * 100));
                    $badgeVariant = match ($campaign->status) {
                        'aktif' => 'verified',
                        'selesai' => 'privacy',
                        default => 'pending',
                    };
                @endphp
                <x-table.tr>
                    <x-table.td>
                        <div class="font-semibold text-ink">{{ $campaign->judul }}</div>
                        <div class="text-xs text-ink-muted capitalize">{{ $campaign->kategori }}</div>
                    </x-table.td>
                    <x-table.td class="whitespace-nowrap">Rp {{ number_format((float) $campaign->target_dana, 0, ',', '.') }}</x-table.td>
                    <x-table.td class="whitespace-nowrap">
                        <span class="font-semibold text-primary">Rp {{ number_format($terkumpul, 0, ',', '.') }}</span>
                        <span class="text-xs text-ink-muted">({{ $persen }}%)</span>
                    </x-table.td>
                    <x-table.td>
                        <x-badge :variant="$badgeVariant">{{ ucfirst($campaign->status) }}</x-badge>
                    </x-table.td>
                    <x-table.td align="right">
                        <div class="inline-flex items-center gap-2">
                            <x-button variant="secondary" size="sm" data-modal-open="edit-campaign-{{ $campaign->id }}">
                                Edit
                            </x-button>
                            <form method="POST" action="{{ route('amil.campaigns.destroy', $campaign) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                            </form>
                        </div>
                    </x-table.td>
                </x-table.tr>
            @endforeach
        </x-table>

        <div class="pt-2">{{ $campaigns->links() }}</div>

        @foreach ($campaigns as $campaign)
            <x-modal id="edit-campaign-{{ $campaign->id }}" title="Edit Program Kampanye" subtitle="Perbarui informasi dan status kampanye">
                <form method="POST" action="{{ route('amil.campaigns.update', $campaign) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-input name="judul" label="Judul Kampanye" :value="$campaign->judul" :required="true" />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-ink-muted">Kategori</label>
                            <select name="kategori" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                                @foreach (['zakat' => 'Zakat', 'sedekah' => 'Sedekah', 'wakaf' => 'Wakaf'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($campaign->kategori === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-ink-muted">Status</label>
                            <select name="status" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                                @foreach (['aktif' => 'Aktif', 'selesai' => 'Selesai', 'draf' => 'Draf'] as $val => $lbl)
                                    <option value="{{ $val }}" @selected($campaign->status === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <x-input name="target_dana" type="number" label="Target Dana (Rp)" :value="(int) $campaign->target_dana" :monospace="true" :required="true" />
                    <div class="space-y-2">
                        <label class="block text-xs font-medium text-ink-muted">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" required class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">{{ $campaign->deskripsi }}</textarea>
                    </div>
                    <div class="flex justify-end gap-3 pt-2">
                        <x-button variant="secondary" data-modal-close>Batal</x-button>
                        <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
                    </div>
                </form>
            </x-modal>
        @endforeach
    @endif

    <x-modal id="create-campaign-modal" title="Tambah Kampanye Baru" subtitle="Buat program Zakat, Sedekah, atau Wakaf">
        <form method="POST" action="{{ route('amil.campaigns.store') }}" class="space-y-4">
            @csrf
            <x-input name="judul" label="Judul Kampanye" placeholder="Contoh: Pembangunan Masjid Desa" :required="true" />
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-xs font-medium text-ink-muted">Kategori</label>
                    <select name="kategori" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                        <option value="zakat">Zakat</option>
                        <option value="sedekah">Sedekah</option>
                        <option value="wakaf">Wakaf</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-xs font-medium text-ink-muted">Status</label>
                    <select name="status" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                        <option value="aktif">Aktif</option>
                        <option value="draf">Draf</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <x-input name="target_dana" type="number" label="Target Dana (Rp)" placeholder="100000000" :monospace="true" :required="true" />
            <div class="space-y-2">
                <label class="block text-xs font-medium text-ink-muted">Deskripsi</label>
                <textarea name="deskripsi" rows="3" required placeholder="Jelaskan tujuan dan rencana penyaluran..." class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Kampanye</x-button>
            </div>
        </form>
    </x-modal>
@endsection
