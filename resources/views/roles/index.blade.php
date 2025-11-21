<x-app>
    <x-slot:title>Data Role</x-slot:title>

    <x-alert />

    <div class="card p-3 rounded">
        <x-header-button-data 
            :create_route="'roles.create'" 
            table_id="tableRoles"
            accessName="manage-roles"
        />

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
                ['title' => 'Nama Jabatan', 'priority' => 1],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($roles as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->jenis_role }}</td>
                        <td>
                            <div class="d-flex justify-content-start justify-content-md-center gap-3">
                                <x-button-control-data 
                                    :item="$item"
                                    prefixRoute="roles"
                                    modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                    accessName="manage-roles"
                                />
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
        <x-modal 
            id="modalDataDelete{{ $item->id }}" 
            action="{{ route('roles.destroy', $item->id) }}" 
            :isDelete="true"
            method="DELETE"
        />
    @endforeach
</x-app>
