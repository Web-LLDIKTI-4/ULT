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
        class="btn btn-sm {{ $class }} btn-loading"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        {{ $attributes }}
    >
        {{-- Spinner & text untuk mode loading --}}
        <span class="spinner-border spinner-border-sm me-2 d-none align-middle" role="status" aria-hidden="true"></span>
        <span id="btnText" class="align-middle">{{ $slot }}</span>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btns = document.querySelectorAll('.btn-loading');
            btns.forEach(function(btn) {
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
        });
    </script>
@else
    {{-- Tombol biasa tanpa behavior loading --}}
    <button
        class="btn btn-sm {{ $class }}"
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
