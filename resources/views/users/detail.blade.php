<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>
    <x-slot:breadcrumb>Tambah Pengguna</x-slot:breadcrumb>
    
    <x-alert />
    <div class="card shadow-lg border-0 p-4 mb-4" style="max-width: 600px; margin:auto;">
        <div class="d-flex align-items-center mb-3">
            <div class="flex-shrink-0">
                @if ($user->foto)
                    <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Pengguna" class="rounded-circle" style="width:48px; height:48px; object-fit:cover;">
                @else
                    <span class="avatar bg-primary text-white rounded-circle" style="width:48px;height:48px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">
                        <i class="ti ti-user"></i>
                    </span>
                @endif
            </div>
            <div class="flex-grow-1 ms-3">
                <h4 class="mb-0">{{ $user->name }}</h4>
                <small class="text-muted">{{ $user->email }}</small>
            </div>
            <span class="badge border-0 bg-info ms-3">{{ $user->roles->jenis_role ?? '-' }}</span>
        </div>
        <hr>
        <div class="row mb-2">
            <div class="col-6 mb-2">
                <strong>Nama Lengkap:</strong><br>
                {{ $user->name ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Nomor Kontak:</strong><br>
                {{ $user->phone ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Tanggal Daftar:</strong><br>
                {{ $user->created_at ?? '-' }}
            </div>
            <div class="col-6 mb-2">
                <strong>Status Akun:</strong><br>
                <span class="badge border-0 bg-{{ $user->status_account === 'active' ? 'success' : 'danger' }}">{{ $user->status_account === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
        </div>
        <hr>
        <div class="d-flex justify-content-end gap-3">
            @if ($user->status_account === 'active')
                <form action="{{ route('users.update_status', $user->id) }}" method="POST" class="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="inactive">
                    <x-button type="submit" class="btn-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Nonaktifkan Akun">
                        Nonaktifkan
                    </x-button>
                </form>
            @else
                <form action="{{ route('users.update_status', $user->id) }}" method="POST" class="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="active">
                    <x-button type="submit" class="btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Aktifkan Akun">
                        Aktifkan
                    </x-button>
                </form>
            @endif
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">
                <i class="ti ti-edit"></i> Edit
            </a>
        </div>
    </div>
</x-app>
