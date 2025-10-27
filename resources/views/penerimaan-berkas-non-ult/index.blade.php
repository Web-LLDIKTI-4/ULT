<x-app>
    <x-slot:title>Data Penerimaan Berkas Non ULT</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            table_id="berkasNonULTTable"
            accessName="manage-penerimaan-berkas-non-ult"
            :create_route="'penerimaan-berkas-non-ult.create'"
        />
        
        {{-- Datatables --}}
        @php
            $columns = [
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Pengirim', 'priority' => 1],
                ['title' => 'Tujuan', 'priority' => 2],
                ['title' => 'Nama Penerima'],
                ['title' => 'Tanggal Berkas Diterima'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ];
        @endphp
        
        <x-datatable
            id="berkasNonULTTable"
            :data="$berkasNonULT"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($berkasNonULT as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->nama_pengirim }}</td>
                        <td>{{ $item->tujuan }}</td>
                        <td>{{ $item->user->name }}</td>
                        <td>
                            @if ($item->tanggal_diterima)
                                {{ \Carbon\Carbon::parse($item->tanggal_diterima)->translatedFormat('d F Y, H:i') }} WIB
                            @endif
                        </td>
                        <td>
                            <x-button-control-data 
                                :item="$item"
                                accessName="manage-penerimaan-berkas-non-ult"
                                prefixRoute="penerimaan-berkas-non-ult"
                            />
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
</x-app>
