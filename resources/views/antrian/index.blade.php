<x-app>
    <x-slot:title>Data Antrian</x-slot:title>

    <x-alert />
    <div class="card p-3">
        {{-- Datatables --}}
        <x-datatable
            id="antrianTable"
            :data="$queues"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 2,
                    'label' => 'Waktu Dipanggil',
                    'type' => 'date',
                    'placeholder' => 'Pilih Tanggal',
                ],
                [
                    'column' => 3,
                    'label' => 'Waktu Selesai',
                    'type' => 'date',
                    'placeholder' => 'Pilih Tanggal',
                ]
            ]"
            :columns="[
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nomor Antrian', 'priority' => 1],
                ['title' => 'Waktu Dipanggil', 'priority' => 2],
                ['title' => 'Waktu Selesai'],
                ['title' => 'Status'],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($queues as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration + ($queues->currentPage() - 1) * $queues->perPage() }}
                        </td>
                        <td>{{ $item->number }}</td>
                        <td>{{ $item->called_at }}</td>
                        <td>{{ $item->finished_at }}</td>
                        <td>
                            @if($item->status === 'waiting')
                                <span class="badge bg-warning">Menunggu</span>
                            @elseif($item->status === 'served')
                                <span class="badge bg-info">Dipanggil</span>
                            @elseif($item->status === 'finished')
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($queues as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('antrian.destroy', $item->id) }}" 
        />
    @endforeach
</x-app>
