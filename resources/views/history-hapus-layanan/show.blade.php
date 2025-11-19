<x-app>
    <x-slot:title>Detail History Hapus Layanan</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Penghapus</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->user->name }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->layanan ?? '-' }}</td>
                </tr>
                @if ($history->platform_layanan)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Platform Layanan</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $history->platform_layanan }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 300px;">Kategori Tamu / Pelapor</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->kategori_tamu_pelapor }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Jenis Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->jenis_layanan }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Klasifikasi Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        {{ $history->klasifikasi_layanan }}
                    </td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">PIC Tim Kerja</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->tim_kerja }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Tanggal Layanan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($history->tanggal_layanan)->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Identitas / Nama</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->nama }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Asal</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $history->asal }}</td>
                </tr>
                @if ($history->nomor_agenda)
                    <tr>
                        <td class="fw-bold" style="width: 200px;">Nomor Agenda</td>
                        <td style="width: 10px;">:</td>
                        <td>{{ $history->nomor_agenda }}</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 200px;">Alasan Dihapus</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($history->alasan_hapus) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 200px;">Tanggal Dihapus</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($history->tanggal_hapus)->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
            </table>
            
            <x-button-control-show 
                :item="$history"
                accessName="manage-history-hapus-layanan"
                prefixRoute="history-hapus-layanan"
            />
        </div>
    </div>
</x-app>
