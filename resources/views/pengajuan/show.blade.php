<x-app>
    <x-slot:title>Detail Pengajuan Audiensi</x-slot:title>

    <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col">
        <table class="table table-borderless mb-4">
            <tr>
                <td class="fw-semibold" style="width: 300px;">Nama Pengusul</td>
                <td style="width: 10px;">:</td>
                <td>{{ $pengajuan->user->name }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 300px;">Perihal</td>
                <td style="width: 10px;">:</td>
                <td>{{ $pengajuan->perihal }}</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 300px;">Waktu Perencanaan</td>
                <td style="width: 10px;">:</td>
                <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal)->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 200px;">Pelakasanaan</td>
                <td style="width: 10px;">:</td>
                <td>
                    @if ($pengajuan->pelaksanaan === 'daring')
                        <span class="badge rounded-pill px-3 py-2 bg-secondary text-white">
                            Daring / Online
                        </span>
                    @elseif ($pengajuan->pelaksanaan === 'luring')
                        <span class="badge rounded-pill px-3 py-2 bg-secondary text-white">
                            Luring / Tatap Muka
                        </span>
                    @endif
                </td>
            </tr>
            @if ($pengajuan->pelaksanaan === 'luring')
                <tr>
                    <td class="fw-semibold" style="width: 200px;">Tempat Pertemuan</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $pengajuan->tempat_pertemuan }}</td>
                </tr>
            @endif
            <tr>
                <td class="fw-semibold" style="width: 200px;">Status Usulan</td>
                <td style="width: 10px;">:</td>
                <td>
                    @if ($pengajuan->status === 'pending')
                        <span class="badge rounded-pill px-3 py-2 bg-warning text-white">
                            <i class="ti ti-clock-hour-1"></i>
                            Menunggu Verifikasi
                        </span>
                    @elseif($pengajuan->status === 'approved')
                        <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-success">
                            <i class="ti ti-check"></i>
                            Disetujui
                        </span>
                    @elseif ($pengajuan->status === 'declined')
                        <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-danger">
                            <i class="ti ti-x"></i>
                            Ditolak
                        </span>
                    @else
                        <span class="badge text-white border-0 rounded-pill px-3 py-2 bg-danger">
                            <i class="ti ti-x"></i>
                            Dibatalkan
                        </span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-semibold" style="width: 200px;">Deskripsi</td>
                <td style="width: 10px;">:</td>
                <td>{!! format_text($pengajuan->deskripsi) !!}</td>
            </tr>
        </table>
        <div class="ms-auto d-flex gap-2">
            @if ($pengajuan->pelaksanaan === 'daring' && $pengajuan->status === 'approved')
                <x-button 
                    type="button"
                    onclick="window.location.href='{{ $pengajuan->link_meeting }}'" 
                    class="btn-success text-white"
                >
                    <i class="ti ti-brand-zoom me-1"></i> Mulai Pertemuan
                </x-button>
            @endif
            @if ($pengajuan->status === 'pending' && auth()->user()->getPermissionAccess('manage-pengajuan')->can_update)
                <x-button 
                    type="button" 
                    class="btn-primary" onclick="window.location.href='{{ route('pengajuan.edit', $pengajuan->id) }}'"
                >
                    <i class="ti ti-pencil me-1"></i> Tindak Lanjuti Pengajuan
                </x-button>
            @endif
            <x-button 
                type="button" 
                class="btn-danger" onclick="window.location.href='{{ route('pengajuan.index') }}'"
            >
                <i class="ti ti-arrow-left me-1"></i> Kembali
            </x-button>
        </div>
    </div>
</x-app>
