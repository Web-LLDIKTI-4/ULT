<div class="modal fade" id="modalConfirmDelete" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalConfirmDeleteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalConfirmDeleteLabel">
                    <i class="ti ti-trash me-1"></i> Konfirmasi Hapus
                </h1>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Apakah Anda yakin ingin menghapus data ini?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                {{-- button konfirmasi hapus --}}
                <form id="formDeleteData" action="#" method="POST" class="ps-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger"> Ya, Hapus! </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    // Untuk mengisi action form secara dinamis
    function showDeleteModal(actionUrl) {
        const form = document.getElementById('formDeleteData');
        form.action = actionUrl;
        const modal = new bootstrap.Modal(document.getElementById('modalConfirmDelete'));
        modal.show();
    }
</script>