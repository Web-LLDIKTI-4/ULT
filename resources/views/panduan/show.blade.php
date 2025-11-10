<x-app>
    <x-slot:title>Detail Panduan</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-center col">
            <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
                <table class="table table-borderless mb-4">
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Judul Panduan</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $panduan->judul }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Deskripsi</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! format_text($panduan->deskripsi) ?? '-' !!}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Dokumen Panduan</td>
                        <td style="width: 10px;">:</td>
                        <td>
                            @if ($panduan->nama_file)
                                <button onclick="window.open('{{ asset('storage/dokumen-panduan/' . $panduan->nama_file) }}', '_blank')" class="btn btn-link p-0">
                                    {{ $panduan->nama_file }}
                                </button>
                            @else
                                <span class="text-muted">
                                    <i>Tidak ada dokumen panduan</i>
                                </span>
                            @endif
                        </td>
                    </tr>
                </table>
                <x-button-control-show
                    :item="$panduan"
                    accessName="manage-panduan"
                    prefixRoute="panduan"
                />
            </div>
        </div>

        <iframe 
            src="{{ $panduan->nama_file ? asset('storage/dokumen-panduan/' . $panduan->nama_file) : '' }}" 
            class="col align-self-start"
            style="width:100%; height:80vh; border:none;"
            @if (!$panduan->nama_file)
                class="d-none"
            @endif
        ></iframe>
    </div>
</x-app>
