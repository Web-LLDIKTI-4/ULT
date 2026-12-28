<x-app>
    <x-slot:title>Detail Jadwal Kegiatan Pimpinan</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Kegiatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $jadwal_kegiatan_pimpinan->nama_kegiatan }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Mulai Acara</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal_kegiatan_pimpinan->tanggal_mulai_acara)->translatedFormat('l, d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tanggal Selesai Acara</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if ($jadwal_kegiatan_pimpinan->tanggal_selesai_acara)
                            {{ \Carbon\Carbon::parse($jadwal_kegiatan_pimpinan->tanggal_selesai_acara)->translatedFormat('l, d F Y, H:i') }} WIB
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tempat Kegiatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $jadwal_kegiatan_pimpinan->tempat_kegiatan }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Keterangan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        {!! format_text($jadwal_kegiatan_pimpinan->keterangan ?? '-') !!}
                    </td>
                </tr>
            </table>
            <x-button-control-show 
                :item="$jadwal_kegiatan_pimpinan"
                accessName="manage-jadwal-kegiatan-pimpinan"
                prefixRoute="jadwal-kegiatan-pimpinan"
            />
        </div>
    </div>
</x-app>
