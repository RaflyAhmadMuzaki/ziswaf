@extends('layouts.backoffice', ['role' => 'auditor', 'active' => 'keuangan'])

@section('title', 'Keuangan Makro — AmanahZis')
@section('eyebrow', 'Audit Agregat Tanpa Identitas Donatur')
@section('heading', 'Keuangan Makro ZISWAF')
@section('subtitle', 'Auditor memverifikasi total arus kas agregat per kategori dana dan 8 asnaf tanpa akses ke identitas donatur.')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card label="Total Arus Kas Masuk" :value="'Rp ' . number_format($totalMasuk, 0, ',', '.')" note="Total donasi verified" tone="primary" />
        <x-stat-card label="Total Dana Tersalurkan" :value="'Rp ' . number_format($totalTersalur, 0, ',', '.')" note="Total distribusi 8 asnaf" tone="privacy" />
        <x-stat-card label="Saldo Amanah Siap Salur" :value="'Rp ' . number_format($saldoSiapSalur, 0, ',', '.')" note="Selisih terkumpul & tersalur" tone="default" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <x-card title="Proporsi Dana Masuk per Kategori" subtitle="Rekonsiliasi makro tanpa PII donatur" class="lg:col-span-5">
            <div class="h-64 flex items-center justify-center">
                <canvas id="auditor-macro-chart"></canvas>
            </div>
        </x-card>

        <div class="lg:col-span-7 space-y-6">
            <x-table>
                <x-slot:head>
                    <x-table.th>Kategori Dana</x-table.th>
                    <x-table.th>Terkumpul (Verified)</x-table.th>
                    <x-table.th>Tersalurkan</x-table.th>
                </x-slot:head>

                @foreach ($perKategori as $kategori => $row)
                    <x-table.tr>
                        <x-table.td class="font-semibold capitalize">{{ $kategori }}</x-table.td>
                        <x-table.td class="font-semibold text-primary">Rp {{ number_format($row['masuk'], 0, ',', '.') }}</x-table.td>
                        <x-table.td>Rp {{ number_format($row['keluar'], 0, ',', '.') }}</x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table>

            <x-table>
                <x-slot:head>
                    <x-table.th>Kategori Asnaf</x-table.th>
                    <x-table.th align="right">Total Disalurkan</x-table.th>
                </x-slot:head>

                @foreach ($perAsnaf as $asnaf => $amount)
                    <x-table.tr>
                        <x-table.td class="font-semibold capitalize">{{ str_replace('_', ' ', $asnaf) }}</x-table.td>
                        <x-table.td align="right" class="font-semibold text-primary">Rp {{ number_format($amount, 0, ',', '.') }}</x-table.td>
                    </x-table.tr>
                @endforeach
            </x-table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const canvas = document.getElementById('auditor-macro-chart');
            if (!canvas || !window.Chart) {
                return;
            }
            new window.Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels: ['Zakat', 'Sedekah', 'Wakaf'],
                    datasets: [{
                        data: [
                            {{ $perKategori['zakat']['masuk'] }},
                            {{ $perKategori['sedekah']['masuk'] }},
                            {{ $perKategori['wakaf']['masuk'] }}
                        ],
                        backgroundColor: ['#0F5D4A', '#C8963E', '#2C6E9B'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                },
            });
        });
    </script>
@endsection
