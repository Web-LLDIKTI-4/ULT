<x-app>
    <x-slot:title>Backup Database</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex justify-content-end align-items-center mb-5">
            <form action="{{ route('backup.create') }}" method="POST" class="d-inline">
                @csrf
                <x-button type="submit" class="btn-secondary" onclick="return confirm('Apakah Anda yakin ingin membuat backup database?')">
                    <i class="ti ti-download me-1"></i>
                    Proses Backup Database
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
            themeColor="{{ $setting->theme_color }}"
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
                        <td>
                            @if($item['is_compressed'])
                                <span class="badge bg-success">Compressed SQL</span>
                            @else
                                <span class="badge bg-primary">SQL</span>
                            @endif
                        </td>
                        <td>{{ $item['size'] }}</td>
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

    {{-- Modal Preview Backup --}}
    <div class="modal fade" id="modalPreviewBackup" tabindex="-1" aria-labelledby="modalPreviewBackupLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPreviewBackupLabel">Preview Backup Database</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="previewContent">
                        <div class="text-center">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Mengekstrak dan memuat preview...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="alert alert-info w-100 mb-0">
                        <small>
                            <i class="ti ti-info-circle me-1"></i>
                            <strong>Info Import:</strong> File backup ini dapat diimport ke MySQL:
                            <br><strong>phpMyAdmin:</strong> Upload file <code>.sql.gz</code> langsung (support compressed import)
                            <br><strong>Command Line:</strong> <code>gunzip backup.sql.gz && mysql -u user -p database &lt; backup.sql</code>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>

@push('scripts')
<script>
function previewBackup(filename) {
    $('#modalPreviewBackup').modal('show');
    $('#previewContent').html(`
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Mengekstrak dan memuat preview...</p>
        </div>
    `);
    
    fetch(`/backup/extract/${filename}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                $('#previewContent').html(`
                    <div class="alert alert-success">
                        <i class="ti ti-check me-1"></i>
                        ${data.message}
                    </div>
                    <h6>Preview SQL (50 baris pertama):</h6>
                    <pre class="bg-light p-3 rounded" style="max-height: 400px; overflow-y: auto; font-size: 12px;">${data.preview}</pre>
                `);
            } else {
                $('#previewContent').html(`
                    <div class="alert alert-danger">
                        <i class="ti ti-x me-1"></i>
                        ${data.message}
                    </div>
                `);
            }
        })
        .catch(error => {
            $('#previewContent').html(`
                <div class="alert alert-danger">
                    <i class="ti ti-x me-1"></i>
                    Terjadi kesalahan saat memuat preview: ${error.message}
                </div>
            `);
        });
}
</script>
@endpush
