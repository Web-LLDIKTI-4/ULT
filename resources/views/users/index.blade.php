<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Pengguna</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
            <x-button
                type="button"
                class="btn-custom"
                theme_color="{{ $setting->theme_color }}"
                onclick="window.location.href='{{ route('users.create') }}'">
                <i class="ti ti-plus me-1"></i>
                Tambah Pengguna
            </x-button>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-column flex-md-row gap-2 w-100">
                 <div class="d-flex align-items-center gap-2 col-auto">
                    <label for="limit">Tampilkan</label>
                    <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                        @foreach([5, 10, 25, 50, 100] as $limit)
                            <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                        @endforeach
                    </select>
                    <span>data per halaman</span>
                </div>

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
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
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
                                @if ($user->roles->jenis_role === 1)
                                    <span class="badge bg-danger border-0 w-100 text-white">Not Applicable</span>
                                @else
                                    <div class="d-flex flex-column flex-md-row gap-3">
                                        <x-button type="button" class="btn-primary col" onclick="window.location.href='{{ route('users.detail', $user->id) }}'">
                                            <i class="ti ti-eye"></i>
                                        </x-button>
                                        <x-button 
                                            type="button"
                                            class="btn-danger col"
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

        <x-paginate-button :data="$users" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>
