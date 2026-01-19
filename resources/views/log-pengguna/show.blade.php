<x-app>
    <x-slot:title>Detail Log Aktivitas Pengguna</x-slot:title>

    <x-alert />
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
        <div class="card shadow-lg border-0 p-4 mb-4 align-self-start col table-responsive">
            <table class="table table-borderless mb-4">
                <tr>
                    <td class="fw-bold" style="width: 300px;">Nama Pengguna</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Username</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->user->username ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Role</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->user->roles->jenis_role ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Aktivitas</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->aktivitas ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">IP Address</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->ip_address ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">Lokasi</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->lokasi ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="fw-bold" style="width: 300px;">User Agent</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ $log->user_agent ?? '-' }}</td>
                </tr>
                @if ($log->keterangan)
                    <tr>
                        <td class="fw-bold" style="width: 300px;">Keterangan</td>
                        <td style="width: 10px;">:</td>
                        <td>{!! nl2br(e($log->keterangan)) !!}</td>
                    </tr>
                @endif
                <tr>
                    <td class="fw-bold" style="width: 300px;">Waktu</td>
                    <td style="width: 10px;">:</td>
                    <td>{{ \Carbon\Carbon::parse($log->created_at)->translatedFormat('d F Y, H:i') }} WIB</td>
                </tr>
            </table>
            
            <x-button-control-show 
                :item="$log"
                accessName="manage-log-pengguna"
                prefixRoute="log-pengguna"
            />
        </div>
    </div>
</x-app>
