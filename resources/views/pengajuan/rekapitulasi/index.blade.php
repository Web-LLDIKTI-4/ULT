<x-app>
    <x-slot:title>Data Audiensi</x-slot:title>

    <x-alert />
    @error('file')
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
            <i class="ti ti-circle-x align-self-center fs-5 me-2"></i>
            <div>
                <strong>Gagal!</strong> {{ $message }}
            </div>
            <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
        </div>
    @enderror
    <div class="card p-3">
        @if (auth()->user()->roles->id === 2)
            <div class="d-flex justify-content-end gap-3 mb-5">
                <x-button 
                    type="button"
                    class="btn-primary text-white" 
                    data-bs-toggle="modal"
                    data-bs-target="#modalFileImport"
                >
                    <i class="ti ti-file-import"></i> Import
                </x-button>
                <x-modal-file-import 
                        action="{{ route('pengajuan.import') }}" 
                        id="modalFileImport" 
                        title="Import Data Pengajuan" 
                        note="NOTE : Jika proses error maka pengguna dari pengusul tidak tersedia!"
                        accept=".xlsx,.xls,.csv" 
                        label="Pilih file Excel/CSV"
                        template_link="{{ asset('templates/template_pengajuan.xlsx') }}"
                    />
                <x-export-button 
                    tableId="rekapitulasiPengajuanTable"
                    exportUrl="{{ route('pengajuan.export') }}"
                />
            </div>
        @endif

        <!-- Datatable -->
        @php
            $columns = [
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'user_name', 'name' => 'user.name', 'title' => 'Nama Tamu'],
                ['data' => 'asal_tamu', 'name' => 'asal_tamu', 'title' => 'Asal Tamu'],
                ['data' => 'perihal', 'name' => 'perihal', 'title' => 'Perihal'],
                ['data' => 'formatted_date', 'name' => 'tanggal_audiensi', 'title' => 'Tanggal Audiensi'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ];
        @endphp

        <x-datatable
            id="rekapitulasiAudiensiTable"
            :columns="$columns"
            :ajax="route('rekapitulasi-audiensi.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            paging="true"
            :ordering="true"
            :responsive="true"
        />
    </div>

    {{-- Single Modal --}}
    <x-modal 
        id="modalDataDelete" 
        action="" 
        :isDelete="true"
        method="DELETE"
    />

    <script>
        function showDeleteModal(id) {
            const modal = $('#modalDataDelete');
            const form = modal.find('form');
            form.attr('action', '/rekapitulasi-audiensi/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
