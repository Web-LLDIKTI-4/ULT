<x-app>
    <x-slot:title>Detail Buku Register</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <h5 class="mb-4 text-primary border-bottom pb-2">Detail Buku Register Pelayanan Informasi Publik</h5>
            
            {{-- Informasi Pemohon --}}
            <h6 class="fw-bold text-uppercase text-muted mb-3">Informasi Pemohon</h6>
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nomor Register</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->nomor_register }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Kategori Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->kategori_informasi->nama_kategori_informasi ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->nama_pemohon }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Asal Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->asal_pemohon) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Kontak Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->kontak_pemohon }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Informasi yang Diminta</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->informasi_yang_diminta) !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Tujuan Permintaan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->tujuan_permintaan_informasi) !!}</td>
                </tr>
            </table>

            {{-- Waktu Permintaan dan Tanggapan --}}
            <h6 class="fw-bold text-uppercase text-muted mb-3 mt-4">Waktu Permintaan dan Tanggapan</h6>
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Permintaan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->waktu_permintaan_informasi ? \Carbon\Carbon::parse($data->waktu_permintaan_informasi)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu dan Tanggapan Permohonan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->waktu_dan_tanggapan_permohonan ? \Carbon\Carbon::parse($data->waktu_dan_tanggapan_permohonan)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Penyelesaian Permintaan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($data->waktu_penyelesaian_permintaan_informasi)
                            <span class="badge bg-info">{{ $data->waktu_penyelesaian_permintaan_informasi }} hari</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>

            {{-- Waktu Keberatan --}}
            <h6 class="fw-bold text-uppercase text-muted mb-3 mt-4">Waktu Keberatan</h6>
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Penerimaan Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->waktu_penerimaan_keberatan ? \Carbon\Carbon::parse($data->waktu_penerimaan_keberatan)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Alasan Pengajuan Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->alasan_pengajuan_keberatan ? $data->alasan_pengajuan_keberatan : '-') !!}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Pemberian dan Tanggapan Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->waktu_pemberian_dan_tanggapan_dan_keberatan ? \Carbon\Carbon::parse($data->waktu_pemberian_dan_tanggapan_dan_keberatan)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu Penyelesaian Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($data->waktu_penyelesaian_keberatan)
                            <span class="badge bg-info">{{ $data->waktu_penyelesaian_keberatan }} hari</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>

            {{-- Sengketa Informasi Publik --}}
            <h6 class="fw-bold text-uppercase text-muted mb-3 mt-4">Sengketa Informasi Publik</h6>
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Komisi Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->komisi_informasi ? $data->komisi_informasi : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">PTUN (Banding)</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->ptun_banding ? $data->ptun_banding : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">MA (Kasasi)</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->ma_kasasi ? $data->ma_kasasi : '-' }}</td>
                </tr>
            </table>

            {{-- Status Permohonan --}}
            <h6 class="fw-bold text-uppercase text-muted mb-3 mt-4">Status</h6>
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Status Permohonan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if($data->status_permohonan == 'Selesai')
                            <span class="badge bg-success">{{ $data->status_permohonan }}</span>
                        @else
                            <span class="badge bg-warning text-dark">{{ $data->status_permohonan }}</span>
                        @endif
                    </td>
                </tr>
            </table>
            
            <x-button-control-show
                :item="$data"
                accessName="manage-buku-register-pelayanan-informasi-publik"
                prefixRoute="buku-register-pelayanan-informasi-publik"
            />
        </div>
    </div>
</x-app>
