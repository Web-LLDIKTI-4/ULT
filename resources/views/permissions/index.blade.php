<x-app>
    <x-slot:title>Akses Route Tersedia</x-slot:title>

    <div class="card p-3 rounded">
        {{-- Datatable --}}
        <x-datatable 
            id="tablePermissions"
            :data="$permissions"
            pageLength="10"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No', 'orderable' => false, 'searchable' => false],
                ['title' => 'Hak Akses', 'priority' => 1],
                ['title' => '', 'orderable' => false, 'searchable' => false],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($permissions as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->permission_name }}</td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
