@props([
    'type' => 'submit',
    'id' => 'btnSubmit',
    'class' => '',
    'theme_color' => '',
    'isLoading' => false,        // state awal (opsional)
    'loading_text' => 'Loading...',
    'onclick' => null,
    'loading_button' => false    // kontrol: tombol loading atau tombol biasa
])

@if ($loading_button)
    <button
        type="{{ $type }}"
        id="{{ $id }}"
        class="btn {{ $class }}"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        @if($isLoading) disabled @endif
        @if($onclick) onclick="{{ $onclick }}" @endif
    >
        {{-- Spinner & text untuk mode loading --}}
        <span class="spinner-border spinner-border-sm me-2 @if(!$isLoading)d-none @endif" role="status" aria-hidden="true"></span>
        <span id="btnText">{{ $isLoading ? $loading_text : $slot }}</span>
    </button>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var btn = document.getElementById(@json($id));
        if (!btn) return;
        var spinner = btn.querySelector('.spinner-border');
        var btnText = btn.querySelector('#btnText');
        var form = btn.closest('form');
        if (form) {
            form.addEventListener('submit', function() {
                // aktifkan loading saat form submit
                btn.setAttribute('disabled', 'disabled');
                if (spinner) spinner.classList.remove('d-none');
                if (btnText) btnText.textContent = @json($loading_text);
            });
        }
    });
    </script>
@else
    {{-- Tombol biasa tanpa behavior loading --}}
    <button
        type="{{ $type }}"
        id="{{ $id }}"
        class="btn {{ $class }}"
        style="@if($theme_color)background-color: {{ $theme_color }}; color: #fff;@endif"
        @if($onclick) onclick="{{ $onclick }}" @endif
        {{ $attributes }}
    >
        {{ $slot }}
    </button>
@endif

<style>
.btn { transition: all 0.3s ease-in-out; }
.btn:hover { filter: brightness(0.9); color: #fff; }
</style>
