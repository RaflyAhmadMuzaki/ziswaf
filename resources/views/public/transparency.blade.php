@extends('layouts.app')

@section('title', 'Laporan Transparansi Publik — AmanahZis')

@section('navbar')
    <x-navbar-donatur active="transparansi" />
@endsection

@section('content')
    <div class="max-w-container mx-auto px-4 sm:px-8 py-10 sm:py-16 space-y-10">
        <section class="border-b border-surface-border pb-6 space-y-2">
            <x-badge variant="privacy" :solid="true">Laporan Agregat Publik · Tanpa PII</x-badge>
            <h1 class="text-3xl font-bold tracking-[-0.02px] text-ink">
                Laporan Transparansi &amp; Amanah ZISWAF
            </h1>
            <p class="text-sm leading-[22px] text-ink-muted max-w-2xl">
                Laporan ini hanya menyajikan angka agregat makro penghimpunan dan penyaluran tanpa menampilkan data pribadi donatur maupun penerima manfaat sesuai prinsip larangan tajassus dan Hifz al-Irdh.
            </p>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <x-stat-card label="Total Terhimpun" :value="'Rp ' . number_format($totalTerkumpul, 0, ',', '.')" note="Donasi terverifikasi" tone="primary" />
            <x-stat-card label="Total Tersalurkan" :value="'Rp ' . number_format($totalTersalur, 0, ',', '.')" note="Distribusi 8 asnaf" tone="privacy" />
            <x-stat-card label="Saldo Siap Salur" :value="'Rp ' . number_format($saldoAmanah, 0, ',', '.')" note="Amanah tersisa" tone="default" />
            <x-stat-card label="Program Kampanye" :value="$kampanyeAktif . ' Aktif'" :note="$kampanyeSelesai . ' program selesai'" tone="default" />
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="space-y-4">
                <h2 class="text-xl font-semibold text-ink">Agregat per Kategori ZISWAF</h2>
                <x-table>
                    <x-slot:head>
                        <x-table.th>Kategori</x-table.th>
                        <x-table.th>Terhimpun</x-table.th>
                        <x-table.th>Tersalurkan</x-table.th>
                    </x-slot:head>
                    @foreach ($perKategori as $kategori => $row)
                        <x-table.tr>
                            <x-table.td class="font-semibold capitalize">{{ $kategori }}</x-table.td>
                            <x-table.td class="font-semibold text-primary">Rp {{ number_format($row['terkumpul'], 0, ',', '.') }}</x-table.td>
                            <x-table.td>Rp {{ number_format($row['tersalur'], 0, ',', '.') }}</x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table>
            </div>

            <div class="space-y-4">
                <h2 class="text-xl font-semibold text-ink">Penyaluran per Kategori Asnaf</h2>
                <x-table>
                    <x-slot:head>
                        <x-table.th>Asnaf</x-table.th>
                        <x-table.th align="right">Total Tersalurkan</x-table.th>
                    </x-slot:head>
                    @foreach ($perAsnaf as $asnaf => $amount)
                        <x-table.tr>
                            <x-table.td class="font-semibold capitalize">{{ str_replace('_', ' ', $asnaf) }}</x-table.td>
                            <x-table.td align="right" class="font-semibold text-primary">Rp {{ number_format($amount, 0, ',', '.') }}</x-table.td>
                        </x-table.tr>
                    @endforeach
                </x-table>
            </div>
        </section>
    </div>
@endsection
