<x-app>
    <x-slot:title>Backup Database</x-slot:title>

    <x-alert />

    <div class="card p-3">
        <div class="d-flex justify-content-end align-items-center mb-5">
            <x-button type="submit" class="btn-secondary" data-bs-toggle="modal" data-bs-target="#modalBackupDatabase">
                <i class="ti ti-download me-1"></i>
                Proses Backup Database
            </x-button>

            {{-- Modal Confirm Backup --}}
            <x-modal 
                id="modalBackupDatabase" 
                title="Proses Backup Database" 
                action="{{ route('backup.create') }}" 
                method="POST" 
                confirmButtonText="Proses"
                cancelButtonText="Batal"
            >
                <p>Apakah yakin ingin memproses backup database saat ini? Proses ini dapat memakan waktu beberapa saat tergantung pada ukuran database.</p>
            </x-modal>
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
                                <x-button 
                                    type="button" 
                                    class="btn-secondary text-white btn-sm btn-download" 
                                    data-filename="{{ $item['filename'] }}"
                                    title="Download Backup"
                                >
                                    <i class="ti ti-download"></i>
                                </x-button>
                                <x-button 
                                    type="button" 
                                    class="btn-danger text-white btn-sm btn-delete"  
                                    data-filename="{{ $item['filename'] }}"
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

    {{-- JavaScript for AJAX Download and Delete --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Download Button Handler
            document.querySelectorAll('.btn-download').forEach(button => {
                button.addEventListener('click', function() {
                    const filename = this.getAttribute('data-filename');
                    const url = '{{ route("backup.download", ["filename" => ":filename"]) }}'.replace(':filename', filename);
                    
                    // Show loading state
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="ti ti-loader-2 ti-spin"></i>';
                    this.disabled = true;
                    
                    // Download via AJAX
                    fetch(url)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Download failed');
                            }
                            return response.blob();
                        })
                        .then(blob => {
                            // Create download link
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.href = url;
                            a.download = filename;
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            document.body.removeChild(a);
                            
                            // Reset button
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                        })
                        .catch(error => {
                            // Reset button
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                            console.log(error);
                            // Show error
                            alert('Gagal mendownload file backup');
                        });
                });
            });
            
            // Delete Button Handler
            document.querySelectorAll('.btn-delete').forEach(button => {
                button.addEventListener('click', function() {
                    const filename = this.getAttribute('data-filename');
                    const url = '{{ route("backup.destroy", ["filename" => ":filename"]) }}'.replace(':filename', filename);
                    
                    // Show confirmation
                    if (!confirm(`Apakah Anda yakin ingin menghapus file backup "${filename}"?\n\nFile akan dihapus permanen.`)) {
                        return;
                    }
                    
                    // Show loading state
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="ti ti-loader-2 ti-spin"></i>';
                    this.disabled = true;
                    
                    // Delete via AJAX
                    fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('File backup berhasil dihapus');
                            // Reload page to update list
                            window.location.reload();
                        } else {
                            // Reset button
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                            
                            alert(data.message || 'Gagal menghapus file backup');
                        }
                    })
                    .catch(error => {
                        // Reset button
                        this.innerHTML = originalHTML;
                        this.disabled = false;
                        
                        alert('Terjadi kesalahan saat menghapus file');
                    });
                });
            });
        });
    </script>
</x-app>