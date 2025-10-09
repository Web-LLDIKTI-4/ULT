<x-app>
    <x-slot:title>Manajemen Jabatan Pengguna</x-slot:title>

    <x-alert />

    <div class="card p-3 rounded">
        <div class="d-flex gap-2 ms-auto mb-5">
            <x-button
                type="button"
                class="btn-primary"
                onclick="window.location.href='{{ route('roles.create') }}'">
                <i class="ti ti-plus me-1"></i>
                Tambah Data
            </x-button>
        </div>
        {{-- Filtering --}}
        <x-filtering :route="route('roles.index')" />

        {{-- Datatable --}}
        <x-datatable
            id="tableRoles"
            :data="$roles"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Jabatan'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($roles as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($roles->currentPage() - 1) * $roles->perPage() }}</td>
                        <td>{{ $item->jenis_role }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button type="button" class="btn-info" onclick="window.location.href='{{ route('roles.edit', $item->id) }}'">
                                    <i class="ti ti-pencil"></i>
                                </x-button>

                                @if ($item->id > 6)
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
    @foreach ($roles as $item)
        <x-modal-delete id="modalDataDelete{{ $item->id }}" url_route="{{ route('roles.destroy', $item->id) }}" />
    @endforeach
</x-app>
