<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            title="Import Rekapitulasi Audiensi"
            :is_import="true"
            :is_export="true"
            accept=".xlsx"
            :create_route="'rekapitulasi-audiensi.create'"
            :import_route="'rekapitulasi-audiensi.import'" 
            :export_route="'rekapitulasi-audiensi.export'" 
            :template="'template_audiensi.xlsx'"
            table_id="rekapitulasiAudiensiTable"
            accessName="manage-rekapitulasi-audiensi"
        />

        <!-- Datatable -->
        <x-datatable
            id="rekapitulasiAudiensiTable"
            :data="$rekap"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nama Tamu', 'priority' => 1],
                ['title' => 'Asal Tamu', 'priority' => 2],
                ['title' => 'Kontak Tamu'],
                ['title' => 'Tanggal Audiensi'],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($rekap as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_tamu }}</td>
                        <td>{{ $item->asal_tamu }}</td>
                        <td class="text-start">{{ $item->kontak }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_audiensi)->translatedFormat('d F Y') }}</td>
                        <td class="text-center">
                            <x-button-control-data 
                                :item="$item"
                                prefixRoute="rekapitulasi-audiensi"
                                modalDeleteTarget="#modalDataDelete{{ $item->id }}"
                                accessName="manage-rekapitulasi-audiensi"
                            />
                        </td>
                        <td></td> {{-- Empty cell for responsive control --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>
    @foreach ($rekap as $item)
        <x-modal 
            id="modalDataDelete{{ $item->id }}" 
            action="{{ route('rekapitulasi-audiensi.destroy', $item->id) }}" 
            :isDelete="true"
            method="DELETE"
        />
    @endforeach
</x-app>
