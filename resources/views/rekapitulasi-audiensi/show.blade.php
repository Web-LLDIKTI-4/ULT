<x-app>
    <x-slot:title>Detail Data Audiensi</x-slot:title>

    <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col">
        <table class="table table-borderless mb-4">
            <tr>
                <td class="fw-semibold" style="width: 300px;">Nama Tamu</td>
                <td style="width: 10px;">:</td>
                <td>{{ $rekap->nama_tamu }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 300px;">Asal Tamu</td>
                <td style="width: 10px;">:</td>
                <td>{{ $rekap->asal_tamu }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 300px;">Kontak Tamu</td>
                <td style="width: 10px;">:</td>
                <td>{{ $rekap->kontak }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 300px;">Tanggal Audiensi</td>
                <td style="width: 10px;">:</td>
                <td>{{ \Carbon\Carbon::parse($rekap->tanggal_audiensi)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 200px;">Hasil Pertemuan</td>
                <td style="width: 10px;">:</td>
                <td>{!! format_text($rekap->hasil) !!}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 200px;">Catatan / Tindak Lanjut</td>
                <td style="width: 10px;">:</td>
                <td>
                    @if ($rekap->catatan)
                        {!! format_text($rekap->catatan) !!}
                    @else 
                        -
                    @endif
                </td>
            </tr>
        </table>
        <x-button-control-show
            :item="$rekap"
            accessName="manage-rekapitulasi-audiensi"
            :prefixRoute="'rekapitulasi-audiensi'"
        />
    </div>
</x-app>
