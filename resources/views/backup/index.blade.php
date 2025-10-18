<x-app>
    <x-slot:title>Backup Database</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex justify-content-end align-items-center mb-5">
            <x-button type="submit" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#modalBackupDatabase">
                <i class="ti ti-download me-1"></i>
                Proses Backup Database
            </x-button>
            <x-modal-confirm 
                id="modalBackupDatabase" 
                url_route="{{ route('backup.create') }}" 
            />
        </div>

        {{-- Datatable --}}
        <x-datatable 
            id="jadwalKegiatanTable" 
            :data="$backups" 
            :pageLength=10
            :paging="false"
            :columns="[
                ['title' => 'No.', 'class' => 'text-center', 'orderable' => false, 'searchable' => false, 'priority' => 1],
                ['title' => 'File', 'priority' => 3],
                ['title' => 'Tipe', 'priority' => 5],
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
                            @if($item['is_compressed'])
                                <i class="ti ti-file-zip me-2 text-success"></i> 
                            @else
                                <i class="ti ti-file-database me-2 text-primary"></i> 
                            @endif
                            {{ $item['filename'] }}
                        </td>
                        <td class="text-center">
                            @if($item['is_compressed'])
                                <span class="badge bg-success">Compressed SQL</span>
                            @else
                                <span class="badge bg-primary">SQL</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $item['size'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($item['created_at'])->translatedFormat('d F Y, H:i') }} WIB</td>
                        <td>
                            <div class="d-flex gap-2 justify-content-start justify-content-md-center align-items-center">
                                <x-button type="button" class="btn-secondary text-white btn-sm" onclick="window.location.href='{{ route('backup.download', $item['filename']) }}'" title="Download Backup">
                                    <i class="ti ti-download"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white btn-sm"  
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalDataDelete{{ $loop->index }}"
                                    title="Hapus Backup"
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
    </div>

    {{-- Modal Array --}}
    @foreach ($backups as $item)
        <x-modal-delete id="modalDataDelete{{ $loop->index }}" url_route="{{ route('backup.destroy', $item['filename']) }}" />
    @endforeach
</x-app>