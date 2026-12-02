@extends('layouts.backoffice', ['role' => 'amil', 'active' => 'penyaluran'])

@section('title', 'Laporan Penyaluran — AmanahZis')
@section('eyebrow', 'Akuntabilitas Penyaluran Mustahik')
@section('heading', 'Laporan Penyaluran Dana')
@section('subtitle', 'Penyaluran dicatat per kategori 8 asnaf tanpa data pribadi penerima demi menjaga kehormatan (Hifz al-Irdh).')

@section('actions')
    <x-button variant="primary" data-modal-open="create-distribution-modal">
        Catat Penyaluran Baru
    </x-button>
@endsection

@section('content')
    <x-toast />

    @if ($errors->any())
        <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($distributions->isEmpty())
        <x-empty-state
            title="Belum ada penyaluran tercatat"
            description="Catat penyaluran dana sesuai kategori 8 asnaf dari saldo kampanye yang sudah terverifikasi."
        >
            <x-slot:action>
                <x-button variant="primary" data-modal-open="create-distribution-modal">Catat Penyaluran Baru</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <x-table>
            <x-slot:head>
                <x-table.th>Tanggal</x-table.th>
                <x-table.th>Program Kampanye</x-table.th>
                <x-table.th>Asnaf (Tanpa PII)</x-table.th>
                <x-table.th>Nominal</x-table.th>
                <x-table.th>Keterangan</x-table.th>
            </x-slot:head>

            @foreach ($distributions as $item)
                <x-table.tr>
                    <x-table.td class="whitespace-nowrap">{{ $item->tanggal?->format('d M Y') }}</x-table.td>
                    <x-table.td class="font-semibold">{{ $item->campaign?->judul ?? 'Kampanye' }}</x-table.td>
                    <x-table.td>
                        <x-badge variant="privacy">{{ ucfirst(str_replace('_', ' ', $item->asnaf)) }}</x-badge>
                    </x-table.td>
                    <x-table.td class="font-semibold text-primary whitespace-nowrap">
                        Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                    </x-table.td>
                    <x-table.td>{{ $item->keterangan ?: '-' }}</x-table.td>
                </x-table.tr>
            @endforeach
        </x-table>

        <div class="pt-2">{{ $distributions->links() }}</div>
    @endif

    <x-modal
        id="create-distribution-modal"
        title="Catat Penyaluran Dana"
        subtitle="Nominal tidak boleh melebihi saldo terverifikasi kampanye"
        :open="$errors->any()"
    >
        <form method="POST" action="{{ route('amil.distributions.store') }}" class="space-y-4">
            @csrf

            <div class="space-y-2">
                <label class="block text-xs font-medium text-ink-muted">Kampanye Sumber Dana</label>
                <select name="campaign_id" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                    @foreach ($campaigns as $c)
                        @php
                            $saldo = max(0, (float) ($c->terkumpul ?? 0) - (float) ($c->tersalurkan ?? 0));
                        @endphp
                        <option value="{{ $c->id }}" @selected((int) old('campaign_id') === $c->id)>
                            {{ $c->judul }} (Saldo: Rp {{ number_format($saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input name="nominal" type="number" label="Nominal Penyaluran (Rp)" :monospace="true" :required="true" />
                <div class="space-y-2">
                    <label class="block text-xs font-medium text-ink-muted">Kategori Asnaf</label>
                    <select name="asnaf" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                        @foreach (['fakir', 'miskin', 'amil', 'muallaf', 'riqab', 'gharim', 'fisabilillah', 'ibnu_sabil'] as $asnaf)
                            <option value="{{ $asnaf }}" @selected(old('asnaf') === $asnaf)>
                                {{ ucfirst(str_replace('_', ' ', $asnaf)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-input name="tanggal" type="date" label="Tanggal Penyaluran" :value="now()->format('Y-m-d')" :required="true" />

            <div class="space-y-2">
                <label class="block text-xs font-medium text-ink-muted">Keterangan Penyaluran (Tanpa Identitas Pribadi Penerima)</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Penyaluran paket pangan untuk wilayah binaan." class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Penyaluran</x-button>
            </div>
        </form>
    </x-modal>
@endsection
