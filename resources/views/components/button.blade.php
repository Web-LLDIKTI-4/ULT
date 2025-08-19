@props([
    'class' => '',
    'theme_color' => '',
    'component_type' => '',    
    'modal_text' => '',           // teks tambahan untuk modal konfirmasi hapus
    'url_route' => null, // URL untuk form action jika diperlukan
])

@if ($component_type === 'loading')
    {{-- Tombol dengan behavior loading --}}
    <button
        class="btn {{ $class }}"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        {{ $attributes }}
    >
        {{-- Spinner & text untuk mode loading --}}
        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
        <span id="btnText">{{ $slot }}</span>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById(@json($attributes['id']));
            if (!btn) return;
            var spinner = btn.querySelector('.spinner-border');
            var btnText = btn.querySelector('#btnText');
            var form = btn.closest('form');
            if (form) {
                form.addEventListener('submit', function() {
                    // aktifkan loading saat form submit
                    btn.setAttribute('disabled', 'disabled');
                    if (spinner) spinner.classList.remove('d-none');
                    if (btnText) btnText.textContent = 'Loading...';
                });
            }
        });
    </script>
@elseif ($component_type === 'modal_delete')
    {{-- Tombol biasa tanpa behavior loading --}}
    <button
        class="btn {{ $class }}"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        {{ $attributes }}
    >
        {{ $slot }}
    </button>

    <div class="modal fade" id="{{ $attributes['id'] }}ModalConfirmDelete" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalConfirmDeleteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalConfirmDeleteLabel">
                        <i class="ti ti-trash me-1"></i> Konfirmasi Hapus
                    </h1>
                </div>
                <div class="modal-body">
                    <p class="mb-2">
                        @if ($modal_text)
                            {{ $modal_text }}
                            <br />
                        @endif
                        Apakah Anda yakin ingin menghapus data ini?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Batal</button>
                    {{-- button konfirmasi hapus --}}
                    <form action="{{ $url_route ?? '#' }}" method="POST" class="ps-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"> Ya, Hapus! </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Hapus --}}
@else
    {{-- Tombol biasa tanpa behavior loading --}}
    <button
        class="btn {{ $class }}"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        {{ $attributes }}
    >
        {{ $slot }}
    </button>
@endif

<style>
    .btn-custom { transition: ease-in-out 0.3s; }
    .btn-custom:hover { filter: brightness(0.9); color: #fff; }
</style>
