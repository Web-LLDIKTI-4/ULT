<x-app>
    <x-slot:title>Manajemen Pengguna</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
            <x-button
                type="button"
                class="btn-primary"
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
            <form action="{{ route('users.index') }}" method="GET" class="d-flex gap-2" id="searchForm" autocomplete="off">
                <input type="text" name="query" class="form-control" placeholder="Cari pengguna..." id="searchInput" value="{{ request('query') }}">
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let timer;
                    const input = document.getElementById('searchInput');
                    const form = document.getElementById('searchForm');
                    input.addEventListener('input', function () {
                        clearTimeout(timer);
                        timer = setTimeout(() => {
                            form.submit();
                        }, 400); // debounce 400ms
                    });
                });
            </script>
        </div>
        
        <!-- Data Table -->
        <x-table :data="$users">
            <thead>
                {{-- Mobile View --}}
                <tr class="d-md-none d-table-row">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                </tr>

                {{-- Desktop View --}}
                <tr class="d-md-table-row d-none">
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">No.</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $item)
                    {{-- Mobile View --}}
                    <tr class="d-md-none d-table-row" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $item->id }}" aria-expanded="false" aria-controls="collapse-{{ $item->id }}" style="cursor: pointer;">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $item->name }}
                            <br>
                            @if ($item->status_account === 'active')
                                <span class="badge border-0 bg-success">Aktif</span>
                            @elseif ($item->status_account === 'inactive')
                                <span class="badge border-0 bg-danger">Nonaktif</span>
                            @else
                                <span class="badge border-0 bg-secondary">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr class="d-md-none collapse" id="collapse-{{ $item->id }}">
                        <td class="whitespace-nowrap bg-light">
                            <div class="mt-2">
                                <div class="d-flex justify-content-center gap-3">
                                    @if ($item->roles->jenis_role !== "SUPERADMIN")
                                        <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('users.detail', $item->id) }}'">
                                            <i class="ti ti-eye"></i>
                                        </x-button>
                                        <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('users.edit', $item->id) }}'">
                                            <i class="ti ti-pencil"></i>
                                        </x-button>
                                        <x-button 
                                            type="button" 
                                            class="btn-danger"  
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDataDelete{{ $item->id }}"
                                        >
                                            <i class="ti ti-trash"></i>
                                        </x-button>
                                    @else 
                                        <span class="badge bg-secondary w-100">Not Applicable</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- Desktop View --}}
                    <tr class="d-md-table-row d-none">
                        <td class="whitespace-nowrap text-center">
                            {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                        </td>
                        <td class="whitespace-nowrap">{{ $item->name }}</td>
                        <td class="whitespace-nowrap">{{ $item->email }}</td>
                        <td class="whitespace-nowrap">{{ $item->roles->jenis_role }}</td>
                        <td class="whitespace-nowrap">
                            @if ($item->status_account === 'active')
                                <span class="badge border-0 bg-success">Aktif</span>
                            @elseif ($item->status_account === 'inactive')
                                <span class="badge border-0 bg-danger">Nonaktif</span>
                            @else
                                <span class="badge border-0 bg-secondary">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap">
                            <div class="d-flex justify-content-center gap-3">
                                @if ($item->roles->jenis_role !== "SUPERADMIN")
                                    <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('users.detail', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('users.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                    <x-button 
                                        type="button" 
                                        class="btn-danger"  
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @else 
                                    <span class="badge bg-secondary w-100">Not Applicable</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="d-md-none d-table-row">
                        <td colspan="2" class="text-center text-muted py-4">Data pengguna tidak tersedia.</td>
                    </tr>
                    <tr class="d-md-table-row d-none">
                        <td colspan="6" class="text-center text-muted py-4">Data pengguna tidak tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </x-table>
    </div>

    {{-- Modal Array --}}
    @foreach ($users as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('users.destroy', $item->id) }}" />
    @endforeach
</x-app>
