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
            :columns="[
                ['title' => 'No.', 'orderable' => false, 'searchable' => false],
                ['title' => 'Nomor Antrian', 'priority' => 1],
                ['title' => 'Waktu Dipanggil', 'priority' => 2],
                ['title' => 'Waktu Selesai'],
                ['title' => 'Status'],
                ['title' => 'Dibuat Pada Tanggal'],
                ['title' => '', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true"
            :responsive="true"
        >
            <x-slot:body>
                @foreach($queues as $index => $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>{{ $item->number }}</td>
                        <td>{{ $item->called_at ? \Carbon\Carbon::parse($item->called_at)->translatedFormat('d F Y, H:i') . ' WIB' : '' }}</td>
                        <td>{{ $item->finished_at ? \Carbon\Carbon::parse($item->finished_at)->translatedFormat('d F Y, H:i') . ' WIB' : '' }}</td>
                        <td class="text-center">
                            @if($item->status === 'waiting')
                            <span class="badge bg-warning">Menunggu</span>
                            @elseif($item->status === 'served')
                            <span class="badge bg-info">Dipanggil</span>
                            @elseif($item->status === 'finished')
                            <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td></td>
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    {{-- @foreach ($queues as $item)
        <x-modal-delete 
            id="modalDataDelete{{ $item->id }}" 
            url_route="{{ route('antrian.destroy', $item->id) }}" 
        />
    @endforeach --}}
</x-app>
