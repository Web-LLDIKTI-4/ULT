<x-app>
    <x-slot:title>Backup Database</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex flex-column flex-md-row justify-content-end align-items-start align-items-md-center mb-5 gap-3">
            <form action="{{ route('backup.create') }}" method="POST" class="d-inline">
                @csrf
                <x-button type="submit" class="btn-success" onclick="return confirm('Apakah Anda yakin ingin membuat backup database?')">
                    <i class="ti ti-download me-1"></i>
                    Buat Backup Baru
                </x-button>
            </form>
        </div>

        {{-- Datatable --}}
        <x-datatable 
            id="jadwalKegiatanTable" 
            :data="$backups" 
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'File', 'priority' => 3],
                ['title' => 'Ukuran', 'priority' => 4],
                ['title' => 'Tanggal di Buat', 'priority' => 2],
                ['title' => 'Aksi', 'orderable' => false, 'searchable' => false, 'priority' => 7],
                ['title' => '', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'width' => '30px'],
            ]"
            :ordering="true" 
            :responsive="true"
        >
            <x-slot:body>
                @foreach ($backups as $item)
                    <tr>
                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>
                        <td>
                            <i class="ti ti-file-database me-2 text-primary"></i> 
                            {{ $item['filename'] }}
                        </td>
                        <td>{{ $item['size'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($item['created_at'])->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
                            <div class="d-flex gap-3 justify-content-start justify-content-md-center align-items-center">
                                <x-button type="button" class="btn-secondary text-white" onclick="window.location.href='{{ route('backup.download', $item['filename']) }}'">
                                    <i class="ti ti-download"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $item['filename'] }}"
                                >
                                    <i class="ti ti-trash"></i>
                                </x-button>
                            </div>
                        </td>
                        <td></td> {{-- Kolom kosong untuk control icon --}}
                    </tr>
                @endforeach
            </x-slot:body>
        </x-datatable>
    </div>

    {{-- Modal Array --}}
    @foreach ($backups as $item)
        <x-modal-delete id="modalDataDelete{{ $item['filename'] }}" url_route="{{ route('backup.destroy', $item['filename']) }}" />
    @endforeach
</x-app>
