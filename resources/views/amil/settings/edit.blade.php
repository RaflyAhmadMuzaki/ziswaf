@extends('layouts.backoffice', ['role' => 'amil', 'active' => 'pengaturan'])

@section('title', 'Pengaturan Zakat — AmanahZis')
@section('eyebrow', 'Parameter Syariah & Nisab')
@section('heading', 'Pengaturan Nisab, Harga Emas & Fitrah')
@section('subtitle', 'Nilai ini digunakan langsung oleh kalkulator zakat donatur. Setiap perubahan dicatat ke audit log.')

@section('content')
    <x-toast />

    <div class="max-w-xl">
        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('amil.settings.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-input
                    name="harga_emas_per_gram"
                    type="number"
                    label="Harga Emas per Gram (Rp)"
                    :value="(int) $hargaEmasPerGram"
                    :monospace="true"
                    helper="Nisab zakat maal dihitung otomatis sebesar 85 gram × harga emas."
                    :required="true"
                />

                <div class="p-4 rounded-btn bg-surface border border-surface-border flex items-center justify-between">
                    <span class="text-xs font-medium text-ink-muted">Standar Nisab Maal Saat Ini (85 gr)</span>
                    <span class="font-mono text-sm font-semibold text-primary">
                        Rp {{ number_format($nisabMaal, 0, ',', '.') }}
                    </span>
                </div>

                <x-input
                    name="nominal_fitrah_per_jiwa"
                    type="number"
                    label="Nominal Zakat Fitrah per Jiwa (Rp)"
                    :value="(int) $nominalFitrahPerJiwa"
                    :monospace="true"
                    :required="true"
                />

                <x-button type="submit" variant="primary">Simpan Pengaturan</x-button>
            </form>
        </x-card>
    </div>
@endsection
