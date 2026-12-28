<x-app>
    <x-slot:title>Standar Pelayanan Publik</x-slot:title>

    <x-alert />
    <div class="card p-3">
        <x-header-button-data
            :create_route="'standar-pelayanan.create'"
            table_id="standarPelayananTable"
            accessName="manage-standar-pelayanan"
        />

        <x-datatable
            id="standarPelayananTable"
            :columns="[
                ['data' => 'DT_RowIndex', 'name' => 'DT_RowIndex', 'title' => 'No', 'orderable' => false, 'searchable' => false, 'width' => '5%'],
                ['data' => 'nama', 'name' => 'nama', 'title' => 'Nama Standar Pelayanan Publik'],
                ['data' => 'deskripsi', 'name' => 'deskripsi', 'title' => 'Deskripsi'],
                ['data' => 'nama_file', 'name' => 'nama_file', 'title' => 'Dokumen'],
                ['data' => 'action', 'name' => 'action', 'title' => 'Aksi', 'orderable' => false, 'searchable' => false],
            ]"
            :ajax="route('standar-pelayanan.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :ordering="true"
            :responsive="true"
        />
    </div>

    {{-- Modal detail --}}
    <div class="modal fade" id="modalDetailStandar" tabindex="-1" aria-labelledby="modalDetailStandarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalDetailStandarLabel">Detail Standar Pelayanan Publik</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <dl class="row mb-3">
                        <dt class="col-sm-3">Nama</dt>
                        <dd class="col-sm-9 text-break" id="standarNama"></dd>
                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9 text-break" id="standarDeskripsi" style="white-space: pre-line;"></dd>
                        <dt class="col-sm-3">Dokumen</dt>
                        <dd class="col-sm-9 text-break mb-0" id="standarFile"></dd>
                    </dl>
                    <div id="standarPratinjau"></div>
                </div>
                <div class="modal-footer">
                    <a href="#" id="standarUnduh" class="btn btn-sm btn-success"><i class="ti ti-download me-1"></i>Unduh</a>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <x-modal
        id="modalDataDelete"
        action=""
        :isDelete="true"
        method="DELETE"
    />

    <script>
        $(document).on('click', '.btn-detail-standar', function () {
            const { nama, deskripsi, file, jenis, lihat, unduh } = this.dataset;
            const pratinjau = $('#standarPratinjau').empty();

            $('#standarNama').text(nama);
            $('#standarDeskripsi').text(deskripsi || '-');
            $('#standarFile').text(file || 'Tidak ada dokumen');
            $('#standarUnduh').attr('href', unduh || '#').toggleClass('d-none', !unduh);

            // Dokumen baru dimuat saat modal dibuka
            if (jenis === 'pdf') {
                $('<iframe>', { src: lihat, title: file, class: 'w-100 border rounded' }).css('height', '65vh').appendTo(pratinjau);
            } else if (jenis === 'gambar') {
                $('<img>', { src: lihat, alt: file, class: 'img-fluid border rounded d-block mx-auto' }).appendTo(pratinjau);
            } else if (unduh) {
                $('<div>', { class: 'alert alert-info mb-0', text: 'File Word tidak bisa ditampilkan di browser, silakan unduh.' }).appendTo(pratinjau);
            }

            $('#modalDetailStandar').modal('show');
        });

        $(document).on('hidden.bs.modal', '#modalDetailStandar', function () {
            $('#standarPratinjau').empty();
        });

        function showDeleteModal(id) {
            const modal = $('#modalDataDelete');
            modal.find('form').attr('action', '{{ url('standar-pelayanan') }}/' + id + '/delete');
            modal.modal('show');
        }
    </script>
</x-app>
