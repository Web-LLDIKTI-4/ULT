<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-between mb-5 gap-3">
            <div class="d-flex gap-2 ms-auto">
                <x-button
                    type="button"
                    class="btn-custom"
                    theme_color="{{ $setting->theme_color }}"
                    onclick="window.location.href='{{ route('users.create') }}'">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Pengguna
                </x-button>
            </div>
            {{-- <div class="d-flex gap-2">
                <x-button
                    type="button"
                    class="btn-success col col-md-6"
                    onclick="window.location.href='#'">
                    <i class="ti ti-file-import"></i> Import Excel
                </x-button>
                <x-button
                    type="button"
                    class="btn-danger col col-md-6"
                    onclick="window.location.href='#'">
                    <i class="ti ti-file-export"></i> Export Excel
                </x-button>
            </div> --}}
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-column flex-md-row gap-2 w-100">
                <select name="limit" class="form-select col autosize-select" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>

                <select name="role" class="form-select col autosize-select" onchange="this.form.submit()">
                    <option value="">Semua Role</option>
                    @php
                        $roles = \App\Models\Role::pluck('jenis_role');
                    @endphp
                    @foreach($roles as $role)
                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select col autosize-select" onchange="this.form.submit()">
                    <option value="">Semua Status Akun</option>
                    @php
                        $statuses = ['active', 'inactive'];
                    @endphp
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
            </form>
            <form action="{{ route('users.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search users...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <style>
            .autosize-select {
                width: auto;
                min-width: 120px;
                max-width: 100%;
                display: inline-block;
            }
        </style>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto Profile</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Telepon</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                            </td>
                            <td class="whitespace-nowrap text-center">
                                <img src="{{ safe_image_url($user->foto, 'foto_profiles', 'images/default/avatar.png') }}" alt="{{ $user->name }}" class="rounded-circle" style="width: 40px; height: 40px;">
                            </td>
                            <td class="whitespace-nowrap">{{ $user->name }}</td>
                            <td class="whitespace-nowrap">{{ $user->email }}</td>
                            <td class="whitespace-nowrap">+{{ $user->phone }}</td>
                            <td class="whitespace-nowrap">{{ $user->roles->jenis_role ?? '-' }}</td>
                            <td class="whitespace-nowrap text-center">
                                @if ($user->status_account === null)
                                    -
                                @elseif ($user->status_account === 'active')
                                    <span class="badge bg-success border-0">Aktif</span>
                                @else
                                    <span class="badge bg-danger border-0">Inaktif</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap">
                                @if ($user->roles->jenis_role === 'SUPERADMIN')
                                    <div class="bg-danger text-white rounded px-2 py-1 w-100 text-center">
                                        Not Applicable
                                    </div>
                                @else
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        @if ($user->status_account === 'active')
                                            <form action="{{ route('users.update_status', $user->id) }}" method="POST" class="col">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="inactive">
                                                <x-button type="submit" class="btn-custom btn-warning col" data-bs-toggle="tooltip" data-bs-placement="top" title="Nonaktifkan Akun">
                                                    <i class="ti ti-x"></i>
                                                </x-button>
                                            </form>
                                        @else
                                            <form action="{{ route('users.update_status', $user->id) }}" method="POST" class="col">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="active">
                                                <x-button type="submit" class="btn-custom btn-success col" data-bs-toggle="tooltip" data-bs-placement="top" title="Aktifkan Akun">
                                                    <i class="ti ti-check"></i>
                                                </x-button>
                                            </form>
                                        @endif
                                        <x-button type="button" class="btn-custom btn-info col" onclick="window.location.href='{{ route('users.edit', $user->id) }}'">
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button"
                                            class="btn-custom btn-danger col"
                                            component_type="modal_delete"
                                            id="{{ $user->id }}"
                                            modal_text="Semua data yang berhubungan dengan pengguna ini akan dihapus."
                                            url_route="{{ route('users.destroy', $user->id) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#{{ $user->id }}ModalConfirmDelete">
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data pengguna tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->onEachSide(1)->links() }}
        </div>
    </div>
</x-app>
