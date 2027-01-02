<x-app>
    <x-slot:title>Data Antrian</x-slot:title>

    <x-alert />
    
    @if($dariProduction)
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-start mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="ti ti-cloud-check me-2 fs-4"></i>
            <div>
                <strong>Sync Production Aktif</strong>
                <p class="mb-0 small">Data yang tampil diambil langsung dari database production</p>
            </div>
        </div>
        <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close"></i>
    </div>
    @endif

    <div class="card p-3">
        <div class="d-flex justify-content-end gap-3 mb-4">
            @canAccess('manage-antrian', 'delete')
                <x-button type="button" class="btn-danger" id="btnHapusAntrian" data-bs-toggle="modal" data-bs-target="#modalHapusAntrian" disabled>
                    <i class="ti ti-trash"></i> Hapus Data
                </x-button>
            @endcanAccess
            <x-export-button tableId="antrianTable" exportUrl="{{ route('antrian.export') }}" />
        </div>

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
                ['title' => 'Nomor Antrian', 'data' => 'number', 'name' => 'number', 'priority' => 1, 'defaultContent' => ''],
                ['title' => 'Waktu Dipanggil', 'data' => 'called_at', 'name' => 'called_at', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Waktu Selesai', 'data' => 'finished_at', 'name' => 'finished_at', 'defaultContent' => ''],
                ['title' => 'Waktu Cetak Antrian', 'data' => 'created_at', 'name' => 'created_at', 'defaultContent' => ''],
                ['title' => 'Status', 'data' => 'status_display', 'name' => 'status', 'className' => 'text-center', 'defaultContent' => ''],
            ];
        @endphp
        
        <x-datatable
            id="antrianTable"
            :ajax="route('antrian.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columnFilters="[
                [
                    'column' => 'periode',
                    'label' => 'Periode',
                    'type' => 'select',
                    'width' => '2',
                    'placeholder' => 'Hari Ini',
                    'options' => $periode_options
                ],
                [
                    'column' => 'bulan',
                    'label' => 'Bulan',
                    'type' => 'select',
                    'width' => '2',
                    'placeholder' => 'ALL',
                    'options' => $bulan_options
                ],
            ]"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>

    @canAccess('manage-antrian', 'delete')
        <x-modal id="modalHapusAntrian" :isDelete="true" :action="route('antrian.tampilan.destroy')" method="DELETE">
            <p class="mb-2">
                <strong><span id="jumlahHapusAntrian">0</span> data antrian</strong> yang sesuai filter akan dihapus
                dari database <strong>{{ $dariProduction ? 'production' : 'aplikasi ini' }}</strong>, termasuk yang ada di halaman tabel berikutnya.
            </p>
            <ul class="mb-2">
                <li>Periode: <strong id="periodeHapusAntrian"></strong></li>
                <li>Pencarian: <strong id="cariHapusAntrian"></strong></li>
            </ul>
            <p class="text-danger small mb-0">
                Jika antrian hari ini ikut terhapus, antrian yang masih menunggu akan hilang dan nomor dimulai lagi dari ULT001.
            </p>
            <input type="hidden" name="jumlah">
            <input type="hidden" name="filter_col_periode">
            <input type="hidden" name="filter_col_bulan">
            <input type="hidden" name="query">
        </x-modal>
    @endcanAccess

    @push('scripts')
    <script>
        $(function() {
            const $periode = $('.column-filter[data-column="periode"]');
            const $bulan = $('.column-filter[data-column="bulan"]');

            // Bulan tidak berlaku saat periode "Hari Ini"
            function syncBulan() {
                const hariIni = !$periode.val();
                if (hariIni) $bulan.val('').trigger('change.select2');
                $bulan.prop('disabled', hariIni);
            }

            $periode.on('change', syncBulan);

            // Segarkan label select2 setelah tombol Reset mengosongkan filter
            $('.clear-filters').on('click', function() {
                $periode.trigger('change.select2');
                syncBulan();
            });

            syncBulan();

            // Hapus mengikuti permintaan terakhir tabel, yaitu data yang sedang tampil
            const $tabel = $('#antrianTable');
            const $modal = $('#modalHapusAntrian');

            $tabel.on('draw.dt', function() {
                $('#btnHapusAntrian').prop('disabled', !$tabel.DataTable().page.info().recordsDisplay);
            });

            $modal.on('show.bs.modal', function() {
                const dt = $tabel.DataTable();
                const param = dt.ajax.params();
                const jumlah = dt.page.info().recordsDisplay;
                const periode = param.filter_col_periode || '';
                const bulan = periode ? (param.filter_col_bulan || '') : '';
                const cari = param.search.value || '';
                const label = ($select, nilai) => $select.find('option').filter((i, o) => o.value === nilai).text().trim();

                $('#jumlahHapusAntrian').text(jumlah.toLocaleString('id-ID'));
                $('#periodeHapusAntrian').text(label($periode, periode) + (bulan ? ', ' + label($bulan, bulan) : ''));
                $('#cariHapusAntrian').text(cari || '-');
                $modal.find('[name=jumlah]').val(jumlah);
                $modal.find('[name=filter_col_periode]').val(periode);
                $modal.find('[name=filter_col_bulan]').val(bulan);
                $modal.find('[name=query]').val(cari);
            });
        });
    </script>
    @endpush
</x-app>
