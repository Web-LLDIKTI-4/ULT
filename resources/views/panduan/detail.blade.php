<x-app>
    <x-slot:title>Panduan</x-slot:title>
    <x-slot:breadcrumb>Lihat Panduan</x-slot:breadcrumb>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">{{ $panduan->judul }}</h4>
            <x-button 
                type="button" 
                class="btn-danger" 
                onclick="window.location.href='{{ route('panduan.index') }}'"
            >
                <i class="ti ti-arrow-left me-1"></i>
                Kembali
            </x-button>
        </div>
        <hr>
        <p class="mb-0 rounded-lg bg-light p-3">{!! format_text($panduan->deskripsi ?? '-') !!}</p>

    </div>
</x-app>