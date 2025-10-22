<x-app>
    <x-slot:title>Detail Panduan</x-slot:title>

    <div class="card p-3">
        <h4 class="mb-0">{{ $panduan->judul }}</h4>
        <hr>
        <p class="mb-0 rounded-lg bg-light p-3">{!! format_text($panduan->deskripsi ?? '-') !!}</p>
        <x-button-control-show
            :item="$panduan"
            accessName="manage-panduan"
            prefixRoute="panduan"
        />
    </div>
</x-app>
