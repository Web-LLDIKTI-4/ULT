<x-app>
    <x-slot:title>Akses Route Tersedia</x-slot:title>

    <div class="card p-3 rounded">
        {{-- Filtering --}}
        <x-filtering :route="route('permissions.index')" />

        {{-- Datatable --}}
        <x-datatable 
            id="tablePermissions"
            :data="$permissions"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Hak Akses'],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($permissions as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($permissions->currentPage() - 1) * $permissions->perPage() }}</td>
                        <td>{{ $item->permission_name }}</td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
