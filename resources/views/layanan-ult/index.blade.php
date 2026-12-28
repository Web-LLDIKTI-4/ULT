<x-app>
    <x-slot:title>Data Layanan ULT</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data 
            {{-- title="Import Data Layanan ULT" --}}
            :is_import="true"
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
            :columnFilters="[
                [
                    'column' => 5,
                    'label' => 'Periode',
                    'type' => 'select',
                    'width' => '1',
                    'placeholder' => false,
                    'default' => $currentYear,
                    'options' => $tahun_options
                ],
            ]"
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

    {{-- Pengingat SKM, muncul sekali setelah data berhasil ditambahkan --}}
    @if (session('skm_reminder'))
        <x-modal
            id="modalReminderSkm"
            title="Pengingat Pengisian SKM"
            :justShow="true"
        >
            <div class="text-center">
                <i class="ti ti-clipboard-check text-primary" style="font-size: 4rem;"></i>
                <p class="fs-6 mt-3 mb-4">
                    Data layanan berhasil disimpan. Mohon ingatkan tamu <strong class="text-break">{{ session('skm_reminder') }}</strong>
                    untuk mengisi <strong>Survei Kepuasan Masyarakat (SKM)</strong>.
                </p>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="ti ti-check me-1"></i>Mengerti
                </button>
            </div>
        </x-modal>
        @push('scripts')
            <script>
                $(function () {
                    $('#modalReminderSkm').modal('show');
                });
            </script>
        @endpush
    @endif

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
    // Event delegation untuk buttons
    $(document).on('click', '[data-action="delete"]', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        showDeleteModal(id);
    });
});
</script>
@endpush