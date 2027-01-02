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
        });
    </script>
    @endpush
</x-app>
