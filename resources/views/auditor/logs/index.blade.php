@extends('layouts.backoffice', ['role' => 'auditor', 'active' => 'audit-logs'])

@section('title', 'Log Aktivitas Sistem — AmanahZis')
@section('eyebrow', 'Amanah Data & Integritas Sistem')
@section('heading', 'Dasbor Auditor Sistem')
@section('subtitle', 'Pemantauan audit trail berantai SHA-256, hak portabilitas JSON, dan eksekusi Right to be Forgotten tanpa membuka PII.')

@section('actions')
    <form method="POST" action="{{ route('auditor.logs.verify') }}">
        @csrf
        <x-button type="submit" variant="primary">
            Verifikasi Integritas Log
        </x-button>
    </form>
@endsection

@section('content')
    <x-toast />

    @if (session('chain_error'))
        <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-semibold">
            {{ session('chain_error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card label="Total Aktivitas Data" :value="$totalLogs . ' Log'" tone="default" />
        <x-stat-card label="Permintaan Ekspor JSON" :value="$totalExports . ' Permintaan'" tone="privacy" />
        <x-stat-card label="Penghapusan Akun" :value="$totalDeletes . ' Eksekusi'" tone="danger" />
    </div>

    <x-card title="Filter Log Aktivitas" padding="p-5">
        <form method="GET" action="{{ route('auditor.logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <x-input name="tanggal" type="date" label="Tanggal" :value="$filters['tanggal']" />
            <x-input name="aktor" label="Pseudonim Aktor" placeholder="usr_anon_" :value="$filters['aktor']" :monospace="true" />
            <div class="space-y-2">
                <label class="block text-xs font-medium text-ink-muted">Aksi</label>
                <select name="aksi" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                    <option value="">Semua Aksi</option>
                    @foreach ($availableActions as $act)
                        <option value="{{ $act }}" @selected($filters['aksi'] === $act)>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-button type="submit" variant="primary" class="flex-1">Filter</x-button>
                <x-button variant="secondary" :href="route('auditor.logs.index')">Reset</x-button>
            </div>
        </form>
    </x-card>

    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-ink">Log Aktivitas Sistem (Audit Trail)</h2>
            <span class="font-mono text-xs font-medium text-privacy">SHA-256 CHAINED</span>
        </div>

        @if ($logs->isEmpty())
            <x-empty-state title="Tidak ada log sesuai filter" description="Ubah filter pencarian untuk melihat catatan aktivitas lainnya." />
        @else
            <x-table>
                <x-slot:head>
                    <x-table.th>Waktu (UTC)</x-table.th>
                    <x-table.th>Aktor (Pseudonym)</x-table.th>
                    <x-table.th>Peran</x-table.th>
                    <x-table.th>Aksi &amp; Resource</x-table.th>
                    <x-table.th>Hash SHA-256</x-table.th>
                </x-slot:head>

                @foreach ($logs as $log)
                    <x-table.tr>
                        <x-table.td class="font-mono text-xs whitespace-nowrap">
                            {{ $log->created_at?->utc()->format('d M Y H:i:s') }}
                        </x-table.td>
                        <x-table.td class="font-mono text-xs text-privacy font-medium">
                            {{ $log->actor_pseudonym }}
                        </x-table.td>
                        <x-table.td>
                            <x-badge variant="privacy">{{ ucfirst($log->actor_role) }}</x-badge>
                        </x-table.td>
                        <x-table.td>
                            <div class="font-semibold text-ink text-xs">{{ $log->aksi }}</div>
                            <div class="font-mono text-xs text-ink-muted">
                                {{ $log->resource_type }}{{ $log->resource_id ? ' #' . $log->resource_id : '' }}
                            </div>
                        </x-table.td>
                        <x-table.td class="font-mono text-xs text-ink-muted">
                            {{ substr((string) $log->hash, 0, 16) }}...
                        </x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table>

            <div class="pt-2">{{ $logs->links() }}</div>
        @endif
    </div>
@endsection
