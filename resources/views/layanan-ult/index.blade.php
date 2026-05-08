<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            {{-- title="Import Data Layanan ULT" --}}
            {{-- :is_import="true" --}}
            :is_export="true"
            :create_route="'ult.create'" 
            :import_route="'ult.import'" 
            :export_route="'ult.export'" 
            accept=".xlsx,.zip"
            :template="'template_layanan-ult.xlsx'"
            :template_zip="'template_layanan-ult.zip'"
            table_id="ultTable"
            {{-- :mapping_data="[
                'jenis_layanan' => [
                    'collection' => $jenis_layanan,
                    'keyField' => 'id',
                    'nameField' => 'nama_layanan',
                    'paramName' => 'jenislayananid'
                ],
                'klasifikasi_layanan' => [
                    'collection' => $klasifikasi_layanan,
                    'keyField' => 'id',
                    'nameField' => 'nama_klasifikasi',
                    'paramName' => 'klasifikasilayananid'
                ]
            ]" --}}
            accessName="manage-ult"
        />
        
        {{-- Datatables Server-Side dengan Yajra --}}
        @php
            $columns = [
                [
                    'title' => 'No.', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Nama Tamu', 'data' => 'nama', 'name' => 'nama', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Asal Tamu', 'data' => 'asal', 'name' => 'asal', 'priority' => 3, 'defaultContent' => ''],
                ['title' => 'Jenis Layanan', 'data' => 'jenis_layanan', 'name' => 'jenis_layanan', 'defaultContent' => '-'],
                ['title' => 'Klasifikasi Layanan', 'data' => 'klasifikasi_layanan', 'name' => 'klasifikasi_layanan', 'defaultContent' => '-'],
                ['title' => 'Tanggal', 'data' => 'tanggal', 'name' => 'tanggal', 'defaultContent' => ''],
                ['title' => 'Tanda Terima Dokumen', 'data' => 'tanda_terima', 'name' => 'tanda_terima', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
                ['title' => 'Nama Berkas', 'data' => 'nama_berkas', 'name' => 'tanda_terima.nama_berkas'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="ultTable"
            :ajax="route('ult.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            {{-- :columnFilters="[
                [
                    'column' => 3,
                    'label' => 'Jenis Layanan',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Jenis Layanan',
                    'options' => collect($jenis_layanan)->mapWithKeys(function($item) {
                        return [$item->id => ['display' => $item->nama_layanan, 'value' => $item->id]];
                    })->toArray()
                ],
                [
                    'column' => 4,
                    'label' => 'Klasifikasi Layanan',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Klasifikasi Layanan',
                    'options' => collect($klasifikasi_layanan)->mapWithKeys(function($item) {
                        return [$item->id => ['display' => $item->nama_klasifikasi, 'value' => $item->id]];
                    })->toArray()
                ]
            ]" --}}
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>

    <!-- Modal Delete Confirmation (Single Modal untuk Server-Side) -->
    <x-modal
        id="modalDataDeleteLayanan" 
        :isDelete="true"
        action="" 
        method="DELETE"
    >
        <div class="mt-3">
            <label for="alasan_hapus" class="form-label">Alasan Dihapus <span class="text-danger">*</span></label>
            <textarea 
                class="form-control" 
                id="alasan_hapus" 
                name="alasan_hapus" 
                rows="3" 
                placeholder="Tulis alasan disini..."
                required oninvalid="this.setCustomValidity('Alasan penghapusan harus diisi!')" oninput="this.setCustomValidity('')"></textarea>
        </div>
    </x-modal>

    <!-- Modal QR Code (Single Modal untuk Server-Side) -->
    <x-modal
        id="modalTandaTerima" 
        title="Tanda Terima Dokumen"
        :justShow="true"
    >
        <div id="qrCodeContainer" class="text-center mb-1">
            <img id="qrCodeImage" src="" alt="QR Code" class="mb-3" style="width: 200px; height: 200px;">
        </div>
        <p class="text-center fs-6">Scan QR code untuk melihat tanda terima penerimaan berkas dalam bentuk PDF.</p>
    </x-modal>

    {{-- Define modal functions in inline script to ensure they're available immediately --}}
    <script>
        // Define modal functions globally IMMEDIATELY (not in push)
        window.showQRModal = function(id) {
            const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?data=' + 
                encodeURIComponent('{{ url("tanda-terima") }}/' + id + '/download') + '&size=200x200';
            $('#qrCodeImage').attr('src', qrUrl);
            $('#modalTandaTerima').modal('show');
        };

        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("ult") }}/' + id + '/delete';
            $('#modalDataDeleteLayanan form').attr('action', deleteUrl);
            $('#modalDataDeleteLayanan').modal('show');
        };
    </script>
</x-app>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Document ready, waiting for DataTable...');
    
    // Wait for DataTable initialization
    $('#ultTable').on('init.dt', function() {
        console.log('DataTable initialized!');
        
        var table = $('#ultTable').DataTable();
        var settings = table.settings()[0];
        var originalAjax = settings.ajax;
        
        console.log('Original Ajax:', originalAjax);
        
        // Override ajax configuration
        settings.ajax = {
            url: typeof originalAjax === 'string' ? originalAjax : (originalAjax.url || originalAjax),
            type: 'GET',
            data: function(d) {
                // Get filter values
                var jenisLayanan = $('select[data-column="3"]').val();
                var klasifikasiLayanan = $('select[data-column="4"]').val();
                
                // Add to request data
                d.jenislayananid = jenisLayanan || '';
                d.klasifikasilayananid = klasifikasiLayanan || '';
                
                console.log('Sending request with filters:', {
                    jenislayananid: d.jenislayananid,
                    klasifikasilayananid: d.klasifikasilayananid,
                    search: d.search ? d.search.value : '',
                    draw: d.draw
                });
                
                return d;
            }
        };
        
        console.log('Ajax config updated:', settings.ajax);
    });

    // Event delegation untuk buttons
    $(document).on('click', '[data-action="delete"]', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        console.log('Delete button clicked, id:', id);
        showDeleteModal(id);
    });
    
    // Test filter change
    $(document).on('change', 'select[data-column="3"], select[data-column="4"]', function() {
        console.log('Filter changed:', {
            column: $(this).data('column'),
            value: $(this).val()
        });
    });
});
</script>
@endpush