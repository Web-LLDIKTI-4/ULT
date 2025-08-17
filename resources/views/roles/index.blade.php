<x-app app_name="{{ $setting->app_name }}" theme_color="{{ $setting->theme_color }}" logo_instansi="{{ $setting->logo_small }}" logo_icon="{{ $setting->logo_small }}">
    <x-slot:title>Manajemen Jabatan Pengguna</x-slot:title>

    <x-alert />
    <div class="card p-3 rounded">
        <div class="d-flex gap-2 ms-auto mb-5">
            <x-button
                type="button"
                class="btn-primary"
                onclick="window.location.href='{{ route('roles.create') }}'">
                <i class="ti ti-plus me-1"></i>
                Tambah Jabatan
            </x-button>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between mb-3 gap-3">
            <form action="{{ route('roles.index') }}" method="GET" class="d-flex align-items-center gap-2 col-auto">
                <label for="limit">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto mx-2" onchange="this.form.submit()">
                    @foreach([5, 10, 25, 50, 100] as $limit)
                        <option value="{{ $limit }}" {{ request('limit', 5) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span>data per halaman</span>
            </form>
            <form action="{{ route('roles.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="query" class="form-control" placeholder="Search role...">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>
        <!-- Desktop Table -->
        <div class="d-none d-md-block border rounded overflow-hidden">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 50px;">No.</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis Role</th>
                        <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td class="whitespace-nowrap text-center">
                                {{ $loop->iteration }}
                            </td>
                            <td class="whitespace-nowrap">
                                {{ $role->jenis_role }}
                            </td>
                            <td class="whitespace-nowrap">
                                <div class="d-flex gap-2">
                                    @if ($role->id <= 4)
                                        <x-button
                                            type="button"
                                            onclick="window.location.href='{{ route('roles.edit', $role->id) }}'"
                                            class="btn-info col"
                                        >
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                    @else
                                        <x-button
                                            type="button"
                                            onclick="window.location.href='{{ route('roles.edit', $role->id) }}'"
                                            class="btn-info col"
                                        >
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button"
                                            class="btn-danger col"
                                            component_type="modal_delete"
                                            id="{{ $role->id }}"
                                            url_route="{{ route('roles.destroy', $role->id) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#{{ $role->id }}ModalConfirmDelete"
                                        >
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data jabatan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-paginate-button :data="$roles" theme_color="{{ $setting->theme_color }}" />
    </div>
</x-app>