<div class="sidebar sidebar-style-2" data-background-color="white">
    {{-- Sidebar Logo --}}
    <div class="sidebar-logo">
        {{-- Logo Header --}}
        <x-logo-header logo="{{ $attributes['logo'] }}" />
    </div>

    {{-- Sidebar Menu --}}
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-primary">
                {{-- DASHBOARD --}}
                @if (in_array(auth()->user()->roleid, [1, 2, 3, 4, 5, 7]))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('dashboard.index') }}" :active="request()->routeIs('dashboard.index')">
                            <i class="ti ti-layout-dashboard"></i>
                            <p>Dashboard</p>
                        </x-sidebar-link>
                    </li>
                @endif

                {{-- SUPERADMIN --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('superadmin'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Master Data</h4>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-kategori-tamu'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('kategori-tamu.index') }}" :active="request()->routeIs('kategori-tamu.*')">
                            <i class="ti ti-category"></i>
                            <p>Kategori Tamu</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-klasifikasi-layanan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('klasifikasi-layanan.index') }}" :active="request()->routeIs('klasifikasi-layanan.*')">
                            <i class="ti ti-category-2"></i>
                            <p>Klasifikasi Layanan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-jenis-layanan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('jenis-layanan.index') }}" :active="request()->routeIs('jenis-layanan.*')">
                            <i class="ti ti-headset"></i>
                            <p>Jenis Layanan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-platform-pengaduan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('platform-pengaduan.index') }}" :active="request()->routeIs('platform-pengaduan.*')">
                            <i class="ti ti-server"></i>
                            <p>Platform Pengaduan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-status-tindaklanjut'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('status-tindaklanjut.index') }}" :active="request()->routeIs('status-tindaklanjut.*')">
                            <i class="ti ti-recycle"></i>
                            <p>Status Tindak Lanjut</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-status-pengaduan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('status-pengaduan.index') }}" :active="request()->routeIs('status-pengaduan.*')">
                            <i class="ti ti-reserved-line"></i>
                            <p>Status Pengaduan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-tim-kerja'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('tim-kerja.index') }}" :active="request()->routeIs('tim-kerja.*')">
                            <i class="ti ti-users-group"></i>
                            <p>Tim Kerja</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-penanggung-jawab-kegiatan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('penanggung-jawab-kegiatan.index') }}" :active="request()->routeIs('penanggung-jawab-kegiatan.*')">
                            <i class="ti ti-users"></i>
                            <p>PJ Kegiatan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-users'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Pengguna</h4>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('view-permissions'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('permissions.index') }}" :active="request()->routeIs('permissions.*')">
                            <i class="ti ti-accessible"></i>
                            <p>Hak Akses</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-roles'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('roles.index') }}" :active="request()->routeIs('roles.*')">
                            <i class="ti ti-user-circle"></i>
                            <p>Role</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-users'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('users.index') }}" :active="request()->routeIs('users.index')">
                            <i class="ti ti-users"></i>
                            <p>Manajemen Pengguna</p>
                        </x-sidebar-link>
                    </li>
                @endif
                {{-- @if (auth()->user()->roles && auth()->user()->hasPermission('manage-users'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('users.pengusul') }}" :active="request()->routeIs('users.pengusul')">
                            <i class="ti ti-users"></i>
                            <p>Manajemen Pengusul</p>
                        </x-sidebar-link>
                    </li>
                @endif --}}

                {{-- OPERATOR PENGADUAN --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-pengaduan'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Data Pengaduan</h4>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-pengaduan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengaduan.index') }}" :active="request()->routeIs('pengaduan.index')">
                            <i class="ti ti-database"></i>
                            <p>Data Pengaduan</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('operator-pengaduan') && auth()->user()->roleid != 7)
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengaduan.create') }}" :active="request()->routeIs('pengaduan.create')">
                            <i class="ti ti-database-plus"></i>
                            <p>Tambah Data</p>
                        </x-sidebar-link>
                    </li>
                @endif
                
                {{-- OPERATOR LAYANAN ULT --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-ult'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Data Layanan ULT</h4>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-ult'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('ult.index') }}" :active="request()->routeIs('ult.index')">
                            <i class="ti ti-database"></i>
                            <p>Data Layanan ULT</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('operator-ult') && auth()->user()->roleid != 7)
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('ult.create') }}" :active="request()->routeIs('ult.create')">
                            <i class="ti ti-database-plus"></i>
                            <p>Tambah Data</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-antrian'))
                    @if (auth()->user()->roles->id != 1 && auth()->user()->hasPermission('manage-antrian'))
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="ti ti-dots fs-5"></i>
                            </span>
                            <h4 class="text-section">Antrian</h4>
                        </li>
                        <li class="nav-item">
                            <x-sidebar-link href="{{ route('antrian.index') }}" :active="request()->routeIs('antrian.index')">
                                <i class="ti ti-users-group"></i>
                                <p>Antrian</p>
                            </x-sidebar-link>
                        </li>
                        <li class="nav-item">
                            <x-sidebar-link href="{{ route('antrian.loket.index') }}" :active="request()->routeIs('antrian.loket.index')">
                                <i class="ti ti-columns"></i>
                                <p>Loket</p>
                            </x-sidebar-link>
                        </li>
                        {{-- <li class="nav-item">
                            <x-sidebar-link href="{{ route('antrian.print.index') }}" :active="request()->routeIs('antrian.print.index')">
                                <i class="ti ti-printer"></i>
                                <p>Cetak Antrian</p>
                            </x-sidebar-link>
                        </li> --}}
                    @endif
                    @if (auth()->user()->roles->id == 1 && auth()->user()->hasPermission('manage-antrian'))
                        <li class="nav-item">
                            <x-sidebar-link href="{{ route('antrian.loket.index') }}" :active="request()->routeIs('antrian.loket.index')">
                                <i class="ti ti-columns"></i>
                                <p>Loket</p>
                            </x-sidebar-link>
                        </li>
                    @endif
                @endif
                
                {{-- SEKRETARIS PIMPINAN --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-pengajuan'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Audiensi</h4>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-pengajuan'))
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('pengajuan.index') }}" :active="request()->routeIs('pengajuan.index')">
                        <i class="ti ti-calendar-time"></i>
                        <p>Pengajuan Audiensi</p>
                    </x-sidebar-link>
                </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('sekretaris-pimpinan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('sekretaris.rekapitulasi-audiensi') }}" :active="request()->routeIs('sekretaris.rekapitulasi-audiensi')">
                            <i class="ti ti-calendar-time"></i>
                            <p>Data Audiensi</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('sekretaris-pimpinan'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('sekretaris.rekapitulasi-audiensi.create') }}" :active="request()->routeIs('sekretaris.rekapitulasi-audiensi.create')">
                            <i class="ti ti-database-plus"></i>
                            <p>Tambah Data</p>
                        </x-sidebar-link>
                    </li>
                @endif
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-jadwal-kegiatan'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Jadwal Kegiatan</h4>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('jadwal-kegiatan.data') }}" :active="request()->routeIs('jadwal-kegiatan.data')">
                            <i class="ti ti-calendar"></i>
                            <p>Jadwal Kegiatan</p>
                        </x-sidebar-link>
                    </li>
                    @if (auth()->user()->roles->id != 1)
                        <li class="nav-item">
                            <x-sidebar-link href="{{ route('jadwal-kegiatan.create') }}" :active="request()->routeIs('jadwal-kegiatan.create')">
                                <i class="ti ti-calendar-plus"></i>
                                <p>Tambah Data</p>
                            </x-sidebar-link>
                        </li>
                    @endif 
                @endif

                {{-- ADMIN PENGADUAN ULT --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('manage-buku-register-pelayanan-informasi-publik'))
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Manajemen Buku Register</h4>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('buku-register-pelayanan-informasi-publik.index') }}" :active="request()->routeIs('buku-register-pelayanan-informasi-publik.index')">
                            <i class="ti ti-database"></i>
                            <p>Data Buku Register</p>
                        </x-sidebar-link>
                    </li>
                @endif

                {{-- PENGUSUL --}}
                @if (auth()->user()->roles && auth()->user()->hasPermission('pengusul'))
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengusul.index') }}" :active="request()->routeIs('pengusul.index')">
                            <i class="ti ti-layout-dashboard"></i>
                            <p>Dashboard</p>
                        </x-sidebar-link>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Pengajuan</h4>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengusul.pengajuan.create') }}" :active="request()->routeIs('pengusul.pengajuan.create')">
                            <i class="ti ti-calendar-plus"></i>
                            <p>Ajukan Pertemuan</p>
                        </x-sidebar-link>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengusul.pengajuan.draft') }}" :active="request()->routeIs('pengusul.pengajuan.draft')">
                            <i class="ti ti-calendar-time"></i>
                            <p>Pengajuan Audiensi</p>
                        </x-sidebar-link>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('pengusul.history.index') }}" :active="request()->routeIs('pengusul.history.*')">
                            <i class="ti ti-calendar-check"></i>
                            <p>Riwayat Pengajuan</p>
                        </x-sidebar-link>
                    </li>
                @endif

                {{-- BACKUP DATABASE (SUPERADMIN ONLY) --}}
                @if (auth()->user()->roles && auth()->user()->roles->id == 1)
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="ti ti-dots fs-5"></i>
                        </span>
                        <h4 class="text-section">Sistem</h4>
                    </li>
                    <li class="nav-item">
                        <x-sidebar-link href="{{ route('backup.index') }}" :active="request()->routeIs('backup.*')">
                            <i class="ti ti-database-export"></i>
                            <p>Backup Database</p>
                        </x-sidebar-link>
                    </li>
                @endif

                {{-- PANDUAN APLIKASI --}}
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="ti ti-dots fs-5"></i>
                    </span>
                    <h4 class="text-section">Panduan Pengguna</h4>
                </li>
                <li class="nav-item">
                    <x-sidebar-link href="{{ route('panduan.index') }}" :active="request()->routeIs('panduan.index')">
                        <i class="ti ti-book"></i>
                        <p>Panduan</p>
                    </x-sidebar-link>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
    .sidebar,
    .sidebar[data-background-color="white"] {
        box-shadow: none;
    }

    @media (min-width: 992px) {
        .sidebar .nav,
        .sidebar[data-background-color="white"] .nav {
            margin-top: 10px;
        }
    }

    .sidebar.sidebar-style-2 .nav .nav-item a {
        padding: 9px 12px;
        border-radius: 12px;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a:hover p,
    .sidebar.sidebar-style-2 .nav .nav-item a:hover i,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus p,
    .sidebar.sidebar-style-2 .nav .nav-item a:focus i,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        p,
    .sidebar.sidebar-style-2
        .nav
        .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a p {
        line-height: normal;
        color: #575962 !important;
    }

    .sidebar.sidebar-style-2 .nav .nav-item a i {
        font-size: 21px !important;
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active {
        background: {{ $attributes['theme_color'] }} !important;
        box-shadow: 0 17px 20px -8px rgba(77, 91, 236, 0.231372549);
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active i {
        color: #ffffff !important;
    }

    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:hover p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:hover i,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:focus p,
    .sidebar.sidebar-style-2 .nav.nav-primary .nav-item .active:focus i {
        color: #ffffff !important;
    }

    .sidebar .nav.nav-primary > .nav-item a:focus i,
    .sidebar .nav.nav-primary > .nav-item a:hover i,
    .sidebar
        .nav.nav-primary
        > .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:focus i,
    .sidebar[data-background-color="white"] .nav.nav-primary > .nav-item a:hover i,
    .sidebar[data-background-color="white"]
        .nav.nav-primary
        > .nav-item
        a[data-toggle="collapse"][aria-expanded="true"]
        i {
        color: {{ $attributes['theme_color'] }} !important;
    }
</style>
