<x-app>
    <x-slot:title>Data Pengguna</x-slot:title>

    <x-alert />
    @error('tujuan')
        <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <div class="card p-3">
        <x-header-button-data 
            :create_route="'users.create'" 
            table_id="tableUsers"
            accessName="manage-users"
        />

        {{-- Datatables Server-Side dengan Yajra --}}
        @php
            $columns = [
                [
                    'title' => 'No', 
                    'data' => 'DT_RowIndex', 
                    'name' => 'DT_RowIndex',
                    'priority' => 1,
                    'orderable' => false, 
                    'searchable' => false, 
                    'className' => 'text-center'
                ],
                ['title' => 'Nama Pengguna', 'data' => 'name', 'name' => 'name', 'priority' => 2, 'defaultContent' => ''],
                ['title' => 'Username', 'data' => 'username', 'name' => 'username', 'priority' => 3, 'defaultContent' => ''],
                ['title' => 'Role', 'data' => 'role', 'name' => 'roles.jenis_role', 'defaultContent' => '-'],
                ['title' => 'Aksi', 'data' => 'action', 'name' => 'action', 'orderable' => false, 'searchable' => false, 'className' => 'text-center'],
            ];
        @endphp
        
        <x-datatable
            id="tableUsers"
            :ajax="route('users.getData')"
            :server-side="true"
            :custom-search="true"
            :custom-length="true"
            :length-options="[5, 10, 25, 50, 100]"
            :paging="true"
            themeColor="{{ $setting->theme_color }}"
            :columns="$columns"
            :ordering="true"
            :responsive="true"
        />
    </div>

    {{-- Single Modal Delete --}}
    <x-modal
        id="modalDataDelete"
        :isDelete="true"
        action=""
        method="DELETE"
        cancelButtonText="Batal"
        confirmButtonText="Hapus"
    />

    {{-- Modal transfer data --}}
    <x-modal
        id="modalTransferData"
        title="Transfer Data Pengguna"
        action=""
        confirmButtonText="Transfer"
    >
        <p class="mb-2">Semua data milik <strong id="transferNama" class="text-break"></strong> akan dipindahkan ke pengguna lain dengan role <strong id="transferRole"></strong>.</p>
        <div id="transferRingkasan" class="border rounded p-2 mb-3" aria-live="polite"></div>
        <div class="mb-3" id="transferPilihan">
            <label for="transferTujuan" class="form-label">Transfer ke <span class="text-danger">*</span></label>
            <select class="form-select" id="transferTujuan" name="tujuan" required></select>
        </div>
        <div class="alert alert-warning mb-0 d-none" id="transferPeringatan" role="alert"></div>
        <div class="alert alert-warning mb-0" id="transferCatatan" style="font-size: 0.9rem;">
            <i class="ti ti-alert-triangle me-1"></i>
            Transfer tidak dapat dibatalkan. Log aktivitas dan history hapus layanan tetap atas nama pengguna asal.
        </div>
    </x-modal>

    {{-- Define modal functions in inline script to ensure they're available immediately --}}
    <script>
        // Define modal functions globally IMMEDIATELY
        window.showDeleteModal = function(id) {
            const deleteUrl = '{{ url("users") }}/' + id + '/delete';
            $('#modalDataDelete form').attr('action', deleteUrl);
            $('#modalDataDelete').modal('show');
        };

        // Peringatan pada tombol transfer yang dinonaktifkan
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Tooltip(document.body, { selector: '.transfer-kosong', trigger: 'hover focus' });
        });

        $(document).on('click', '.btn-transfer-data', function () {
            const { nama, url } = this.dataset;
            const modal = $('#modalTransferData');
            const tujuan = $('#transferTujuan');
            const ringkasan = $('#transferRingkasan').text('Memuat data...');
            const peringatan = $('#transferPeringatan').addClass('d-none');
            const pilihan = $('#transferPilihan, #transferCatatan').addClass('d-none');
            const tombol = modal.find('button[type="submit"]').prop('disabled', true);
            const tampilkanPeringatan = (pesan) => peringatan.text(pesan).removeClass('d-none');

            modal.data('url', url).find('form').attr('action', url);
            $('#transferNama').text(nama);
            $('#transferRole').text('yang sama');
            modal.modal('show');

            $.getJSON(url).done(function ({ data, role, tujuan: daftar }) {
                if (modal.data('url') !== url) return;
                $('#transferRole').text(role);
                ringkasan.empty();
                data.forEach(({ label, jumlah }) => {
                    $('<div>', { class: 'd-flex justify-content-between' })
                        .append($('<span>', { text: label }), $('<strong>', { text: jumlah }))
                        .appendTo(ringkasan);
                });

                if (!data.length) {
                    ringkasan.text('Tidak ada data.');
                    return tampilkanPeringatan(`${nama} tidak memiliki data untuk ditransfer.`);
                }
                if (!daftar.length) {
                    return tampilkanPeringatan(`Tidak ada pengguna lain dengan role ${role}, jadi data belum bisa ditransfer.`);
                }

                // Daftar dari server: role sama, tanpa pengguna asal
                if (tujuan.hasClass('select2-hidden-accessible')) tujuan.select2('destroy');
                tujuan.empty().append(new Option('Pilih pengguna tujuan', ''), ...daftar.map(({ id, nama }) => new Option(nama, id)));
                pilihan.removeClass('d-none');
                tujuan.select2({ dropdownParent: modal, width: '100%' });
                tombol.prop('disabled', false);
            }).fail(function () {
                if (modal.data('url') !== url) return;
                ringkasan.empty();
                tampilkanPeringatan('Gagal memuat data, silakan coba lagi.');
            });
        });
    </script>
</x-app>
