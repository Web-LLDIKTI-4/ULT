<x-app>
    <x-slot:title>Data Layanan Informasi</x-slot:title>

    <x-alert />
    
    <div class="card p-3">
        <x-header-button-data 
            :is_import="true"
            :is_export="true"
            create_route="pengaduan.create" 
            import_route="pengaduan.import"
            title="Import Data Layanan Informasi"
            accept=".xlsx,.zip"
            label="Pilih file Excel/ZIP" 
            template="template_layanan-informasi-publik.xlsx" 
            template_zip="template_layanan-informasi-publik.zip" 
            table_id="pengaduanTable"   
            export_route="pengaduan.export" 
            accessName="manage-pengaduan"
        />

        {{-- Datatables Server-Side dengan Yajra --}}
        <x-datatable
            id="pengaduanTable"
            :ajax="route('pengaduan.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 3,
                    'label' => 'Tanggal Pelayanan',
                    'type' => 'select',
                    'width' => '2',
                    'placeholder' => 'Pilih Tahun',
                    'options' => $tahun_options
                ],
                {{-- [
                    'column' => 4,
                    'label' => 'Platform Layanan Informasi',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Platform Layanan Informasi',
                    'options' => collect($platform_pengaduan)->mapWithKeys(function($item) {
                        return [$item->id => ['display' => $item->nama_platform, 'value' => $item->id]];
                    })->toArray()
                ],
                [
                    'column' => 5,
                    'label' => 'Klasifikasi Layanan',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Klasifikasi Layanan',
                    'options' => collect($klasifikasi_layanan)->mapWithKeys(function($item) {
                        return [$item->id => ['display' => $item->nama_klasifikasi, 'value' => $item->id]];
                    })->toArray()
                ],
                [
                    'column' => 6,
                    'label' => 'Status Layanan Informasi',
                    'type' => 'select',
                    'width' => '3',
                    'placeholder' => 'Semua Status Layanan Informasi',
                    'options' => collect($status_pengaduan)->mapWithKeys(function($item) {
                        return [$item->id => ['display' => $item->nama_status_pengaduan, 'value' => $item->id]];
                    })->toArray()
                ] --}}
            ]"
            :columns="[
                [
                    'title' => 'No.', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Identitas Pelapor', 'data' => 'identitas_pelapor', 'name' => 'identitas_pelapor', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Asal Pelapor', 'data' => 'nama_instansi', 'name' => 'nama_instansi', 'priority' => 3],
                ['title' => 'Tanggal Layanan Informasi', 'data' => 'tanggal_pengaduan', 'name' => 'tanggal_pengaduan', 'defaultContent' => '', 'className' => 'text-center'],
                ['title' => 'Platform Layanan Informasi', 'data' => 'platform_pengaduan', 'name' => 'platform_pengaduan.nama_platform', 'defaultContent' => '-', 'className' => 'text-center'],
                ['title' => 'Kategori Layanan Informasi', 'data' => 'kategori_layanan_informasi', 'name' => 'kategori_layanan_informasi', 'defaultContent' => '-', 'className' => 'text-center'],
                ['title' => 'Klasifikasi Layanan', 'data' => 'klasifikasi_layanan', 'name' => 'klasifikasi_layanan.nama_klasifikasi', 'defaultContent' => '-'],
                ['title' => 'Status', 'data' => 'status', 'name' => 'statuspengaduanid', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ]"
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

    {{-- Define modal functions in inline script to ensure they're available immediately --}}
    <script>
        // Define modal functions globally IMMEDIATELY (not in push)
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("pengaduan") }}/' + id + '/delete';
            $('#modalDataDeleteLayanan form').attr('action', deleteUrl);
            $('#modalDataDeleteLayanan').modal('show');
        };
    </script>
</x-app>

@push('scripts')
<script>
$(document).ready(function() {
    const currentYear = '{{ $currentYear }}';
    const yearFilterSelector = 'select[data-column="3"]';

    // Event delegation untuk buttons action delete
    $(document).on('click', '[data-action="delete"]', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        showDeleteModal(id);
    });
});
</script>
@endpush
