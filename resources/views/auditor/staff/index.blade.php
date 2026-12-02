@extends('layouts.backoffice', ['role' => 'auditor', 'active' => 'staf'])

@section('title', 'Manajemen Staf — AmanahZis')
@section('eyebrow', 'Pengelolaan Hak Akses RBAC')
@section('heading', 'Manajemen Staf Internal')
@section('subtitle', 'Tambah dan atur status keaktifan akun Amil Penyalur serta Auditor Sistem sesuai pemisahan wewenang.')

@section('actions')
    <x-button variant="primary" data-modal-open="create-staff-modal">
        Tambah Staf Baru
    </x-button>
@endsection

@section('content')
    <x-toast />

    @if ($errors->any())
        <div role="alert" class="bg-danger-soft border border-danger text-danger-ink rounded-card px-4 py-3 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('generated_staff_credentials'))
        @php $creds = session('generated_staff_credentials'); @endphp
        <div role="status" class="bg-warning-soft border-2 border-accent rounded-card p-5 space-y-2">
            <div class="font-semibold text-sm text-ink">Kredensial Awal Staf (Ditampilkan Sekali)</div>
            <p class="text-xs text-ink-muted">Catat password awal ini sekarang karena tidak akan ditampilkan ulang.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1 font-mono text-xs text-ink">
                <div class="bg-white border border-surface-border rounded-btn p-2.5">Email: {{ $creds['email'] }}</div>
                <div class="bg-white border border-surface-border rounded-btn p-2.5">Password: {{ $creds['password'] }}</div>
                <div class="bg-white border border-surface-border rounded-btn p-2.5">Pseudonym: {{ $creds['pseudonym'] }}</div>
            </div>
        </div>
    @endif

    <x-table>
        <x-slot:head>
            <x-table.th>Pegawai &amp; Pseudonym</x-table.th>
            <x-table.th>Peran</x-table.th>
            <x-table.th>Status</x-table.th>
            <x-table.th align="right">Aksi</x-table.th>
        </x-slot:head>

        @foreach ($staff as $member)
            <x-table.tr>
                <x-table.td>
                    <div class="font-semibold text-ink">{{ \App\Support\Masker::maskName($member->nama_enc) }}</div>
                    <div class="font-mono text-xs text-ink-muted">
                        {{ \App\Support\Masker::maskEmail($member->email_enc) }} · {{ $member->pseudonym }}
                    </div>
                </x-table.td>
                <x-table.td>
                    <x-badge variant="privacy">{{ ucfirst($member->role) }}</x-badge>
                </x-table.td>
                <x-table.td>
                    <x-badge :variant="$member->status === 'active' ? 'verified' : 'rejected'">
                        {{ $member->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </x-badge>
                </x-table.td>
                <x-table.td align="right">
                    @if ($member->id !== auth()->id())
                        <form method="POST" action="{{ route('auditor.staff.toggle', $member) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <x-button type="submit" :variant="$member->status === 'active' ? 'danger' : 'secondary'" size="sm">
                                {{ $member->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                            </x-button>
                        </form>
                    @else
                        <span class="text-xs text-ink-muted">Akun Anda</span>
                    @endif
                </x-table.td>
            </x-table.tr>
        @endforeach
    </x-table>

    <div class="pt-2">{{ $staff->links() }}</div>

    <x-modal id="create-staff-modal" title="Tambah Staf Baru" subtitle="Password awal di-generate otomatis dan hanya ditampilkan satu kali" :open="$errors->has('email') || $errors->has('nama')">
        <form method="POST" action="{{ route('auditor.staff.store') }}" class="space-y-4">
            @csrf
            <x-input name="nama" label="Nama Lengkap" placeholder="Ustadz Ahmad Fauzi" :required="true" />
            <x-input name="email" type="email" label="Email Internal" placeholder="staf@amanahzis.id" :required="true" />
            <div class="space-y-2">
                <label class="block text-xs font-medium text-ink-muted">Peran</label>
                <select name="role" class="w-full rounded-btn bg-white border border-surface-border px-4 py-3 text-sm text-ink">
                    <option value="amil">Amil Penyalur</option>
                    <option value="auditor">Auditor Sistem</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" data-modal-close>Batal</x-button>
                <x-button type="submit" variant="primary">Buat Akun Staf</x-button>
            </div>
        </form>
    </x-modal>
@endsection
