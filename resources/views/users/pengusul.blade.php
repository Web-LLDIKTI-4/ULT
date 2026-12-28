<x-app>
    <x-slot:title>Data Pengguna</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
            @canAccess('manage-users', 'create')
                <x-button
                    type="button"
                    class="btn-primary"
                    onclick="window.location.href='{{ route('users.create') }}'">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Data
                </x-button>
            @endcanAccess
        </div>

        {{-- Datatable --}}
        <x-datatable
            id="tableUsers"
            :data="$users"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Pengguna'],
                ['title' => 'Email'],
                ['title' => 'Role'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($users as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            @if ($item->status_account == 'active')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                @canAccess('manage-users', 'show')
                                    <x-button type="button" class="btn-primary" onclick="window.location.href='{{ route('users.show', $item->id) }}'">
                                        <i class="ti ti-eye"></i>
                                    </x-button>
                                @endcanAccess
                                @canAccess('manage-users', 'update')
                                    <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('users.edit', $item->id) }}'">
                                        <i class="ti ti-pencil"></i>
                                    </x-button>
                                @endcanAccess
                                @canAccess('manage-users', 'delete')
                                    <x-button
                                        type="button"
                                        class="btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endcanAccess
                            </div>
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    {{-- @foreach ($users as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('users.destroy', $item->id) }}" 
            modal_text="Jika Anda menghapus pengguna ini, semua data terkait pengguna akan dihapus."
        />
    @endforeach --}}
</x-app>
