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

            if (auth()->user()->getPermissionAccess('manage-antrian')->can_delete) {
                $columns[] = ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'priority' => 1, 'orderable' => false, 'searchable' => false, 'className' => 'text-center'];
            }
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
        <x-modal id="modalHapusAntrian" :isDelete="true" method="DELETE">
            <p class="mb-0">
                Antrian <strong id="nomorHapusAntrian"></strong> (<span id="waktuHapusAntrian"></span>) akan dihapus
                dari database {{ $dariProduction ? 'production' : 'aplikasi ini' }}.
            </p>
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

            // Hapus per baris tanpa memuat ulang halaman agar filter tidak kembali ke awal
            const $modal = $('#modalHapusAntrian');
            const $form = $modal.find('form');
            const $submit = $form.find('button[type=submit]');
            const isiSubmit = $submit.html();

            window.showDeleteModal = function(id) {
                const antrian = $('#antrianTable').DataTable().rows().data().toArray().find(row => row.id == id);

                $('#nomorHapusAntrian').text(antrian.number);
                $('#waktuHapusAntrian').text(antrian.created_at);
                $form.attr('action', '{{ url('antrian') }}/' + id + '/delete');
                $modal.modal('show');
            };

            $form.on('submit', function(e) {
                e.preventDefault();

                $.post({ url: $form.attr('action'), data: $form.serialize(), dataType: 'json' })
                    .done(res => tampilkanPesan('success', res.message))
                    .fail(xhr => tampilkanPesan('danger', xhr.status === 419
                        ? 'Sesi berakhir, muat ulang halaman.'
                        : (xhr.responseJSON?.message || 'Hapus data gagal. Silakan coba lagi.')))
                    .always(function() {
                        $modal.modal('hide');
                        $submit.prop('disabled', false).html(isiSubmit);

                        // Mundur satu halaman bila baris terakhir di halaman ini terhapus
                        const dt = $('#antrianTable').DataTable();
                        const info = dt.page.info();
                        if (info.page > 0 && info.end - info.start === 1) dt.page('previous');
                        dt.draw(false);
                    });
            });

            function tampilkanPesan(tipe, pesan) {
                const $alert = $('<div class="alert alert-dismissible fade show mb-4" role="alert"></div>')
                    .addClass('alert-' + tipe)
                    .text(pesan)
                    .append('<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>');

                $('#ajax-alert-container').empty().append($alert);
            }
        });
    </script>
    @endpush
</x-app>
