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
                    <td class="fw-bold" style="width: 300px;">Jadwal Kegiatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($jadwal_kegiatan_pimpinan->jadwal_kegiatan)->translatedFormat('l, d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Lokasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $jadwal_kegiatan_pimpinan->lokasi }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Keterangan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        {!! format_text($jadwal_kegiatan_pimpinan->keterangan) !!}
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
