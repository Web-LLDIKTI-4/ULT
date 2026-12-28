<div class="d-flex gap-2">
    @can('view', $item)
        <button
            type="button"
            class="btn btn-sm btn-info btn-detail-standar"
            data-nama="{{ $item->nama }}"
            data-deskripsi="{{ $item->deskripsi }}"
            data-file="{{ $item->nama_file }}"
            data-jenis="{{ $item->jenisPratinjau() }}"
            data-lihat="{{ $item->jenisPratinjau() ? route('standar-pelayanan.lihat', $item->id) : '' }}"
            data-unduh="{{ $item->path_file ? route('standar-pelayanan.unduh', $item->id) : '' }}"
            title="Lihat Detail"
        >
            <i class="ti ti-eye"></i>
        </button>
        @if ($item->path_file)
            <a href="{{ route('standar-pelayanan.unduh', $item->id) }}" class="btn btn-sm btn-success" title="Unduh Dokumen">
                <i class="ti ti-download"></i>
            </a>
        @endif
    @endcan
    <x-button-control-data
        :item="$item"
        prefixRoute="standar-pelayanan"
        accessName="manage-standar-pelayanan"
        :useDataAttribute="true"
    />
</div>
