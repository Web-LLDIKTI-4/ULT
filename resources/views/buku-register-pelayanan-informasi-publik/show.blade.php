<x-app>
    <x-slot:title>Detail Buku Register</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Nomor Register</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->nomor_register }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Nama Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->nama_pemohon }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Kontak Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->kontak_pemohon }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Alamat Pemohon</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->alamat_pemohon) !!}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Informasi yang Diminta</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->informasi_yang_diminta) !!}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tujuan Permintaan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->tujuan_permintaan_informasi) !!}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Permintaan Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_permintaan_informasi)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Tanggapan Permohonan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_tanggapan_permohonan)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Penerimaan Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->tanggal_penerimaan_keberatan ? \Carbon\Carbon::parse($data->tanggal_penerimaan_keberatan)->translatedFormat('d F Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Alasan Pengajuan Keberatan</td>
                    <td style="width: 10px;">:</td>
                    <td>{!! format_text($data->alasan_pengajuan_keberatan ? $data->alasan_pengajuan_keberatan : '-') !!}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Tanggal Pemberian dan Tanggapan</td>
                    <td style="width: 10px;">:</td>
                    <td>
                        @if ($data->tanggal_pemberian_dan_tanggapan)
                            {{ \Carbon\Carbon::parse($data->tanggal_pemberian_dan_tanggapan)->translatedFormat('d F Y') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;" colspan="3">Sengketa Informasi Publik</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">Komisi Informasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->komisi_informasi ? $data->komisi_informasi : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">PTUN (Banding)</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->ptun_banding ? $data->ptun_banding : '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-semibold" style="width: 300px;">MA (Kasasi)</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $data->ma_kasasi ? $data->ma_kasasi : '-' }}</td>
                </tr>
            </table>
            <div class="text-end">
                @if (in_array(auth()->user()->roles->id, [1, 4, 7]))
                    <x-button type="button" onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.edit', $data->id) }}'" class="btn btn-primary">
                        <i class="ti ti-pencil"></i> Edit
                    </x-button>
                @endif
                <x-button type="button" class="btn-danger" onclick="window.location.href='{{ route('buku-register-pelayanan-informasi-publik.index') }}'">
                    <i class="ti ti-arrow-left me-1"></i>
                    Kembali
                </x-button>
            </div>
        </div>
    </div>
</x-app>
