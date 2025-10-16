<x-app>
    <x-slot:title>Data Pengguna</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end mb-5 gap-3">
            <x-button
                type="button"
                class="btn-primary"
                onclick="window.location.href='{{ route('users.create') }}'">
                <i class="ti ti-plus me-1"></i>
                Tambah Data
            </x-button>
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
            :columnFilters="[
                [
                    'column' => 3, 
                    'label' => 'Jenis Role', 
                    'type' => 'select', 
                    'width' => '3',
                    'placeholder' => 'Semua Role',
                    'options' => collect($roles)->mapWithKeys(function($item) {
                        return [$item->jenis_role => ['display' => $item->jenis_role]];
                    })->toArray()
                ]
            ]"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Pengguna', 'priority' => 1],
                ['title' => 'Email', 'priority' => 2],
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
                        <td>{{ $item->roles->jenis_role }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('users.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>

                                @if ($item->roleid > 1)
                                    <x-button
                                        type="button"
                                        class="btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDataDelete{{ $item->id }}"
                                    >
                                        <i class="ti ti-trash"></i>
                                    </x-button>
                                @endif
                            </div>
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($users as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('users.destroy', $item->id) }}" 
            modal_text="Jika Anda menghapus pengguna ini, semua data terkait pengguna akan dihapus."
        />
    @endforeach
</x-app>
