<div class="modal fade" id="modalLogout" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalLogoutLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">
                    <i class="ti ti-logout me-1"></i> Logout
                </h1>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Apakah Anda yakin ingin logout?
                </p>
            </div>
            <div class="modal-footer">
                <x-button type="button" class="btn-primary px-4" data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i>
                    Batal
                </x-button>
                {{-- button konfirmasi logout --}}
                <form action="{{ route('logout') }}" method="POST" class="ps-2">
                    @csrf
                    <x-button type="submit" class="btn-danger" id="btn-confirm-logout" component_type="loading"> 
                        <i class="ti ti-logout me-1"></i>
                        Ya, Logout! 
                    </x-button>
                </form>
            </div>
        </div>
    </div>
</div>
