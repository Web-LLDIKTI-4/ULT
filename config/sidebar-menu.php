<?php

return [
    [
        'title' => 'Dashboard',
        'route' => 'dashboard.index',
        'icon' => 'ti ti-layout-dashboard',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        // 'permission' => 'view-dashboard', // optional
    ],
    [
        'section' => 'Layanan ULT',
        'permission' => [
            'manage-ult',
            'manage-penerimaan-berkas-ult',
            'manage-penerimaan-berkas-non-ult',
            'manage-antrian',
        ], // optional
        'icon' => 'ti ti-headset',
    ],
    [
        'title' => 'Data Layanan ULT',
        'route' => 'ult.index',
        'icon' => 'ti ti-database',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-ult', // optional
    ],
    [
        'title' => 'Berkas ULT',
        'route' => 'penerimaan-berkas-ult.index',
        'icon' => 'ti ti-files',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-penerimaan-berkas-ult', // optional
    ],
    [
        'title' => 'Berkas Non ULT',
        'route' => 'penerimaan-berkas-non-ult.index',
        'icon' => 'ti ti-files',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-penerimaan-berkas-non-ult', // optional
    ],
    [
        'title' => 'Antrian',
        'route' => 'antrian.index',
        'icon' => 'ti ti-refresh-dot',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-antrian', // optional
    ],
    [
        'title' => 'Loket',
        'route' => 'antrian.loket.index',
        'icon' => 'ti ti-columns',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-antrian', // optional
    ],
    [
        'section' => 'Layanan Informasi',
        'permission' => ['manage-pengaduan'], // optional
        'icon' => 'ti ti-headset',
    ],
    [
        'title' => 'Data Layanan Informasi',
        'route' => 'pengaduan.index',
        'icon' => 'ti ti-database',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-pengaduan', // optional
    ],
    [
        'section' => 'Audiensi',
        'permission' => ['manage-rekapitulasi-audiensi'], // optional
        'icon' => 'ti ti-brand-hipchat',
    ],
    [
        'title' => 'Data Audiensi',
        'route' => 'rekapitulasi-audiensi.index',
        'icon' => 'ti ti-report',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-rekapitulasi-audiensi', // optional
    ],
    [
        'section' => 'Jadwal Kegiatan',
        'permission' => ['manage-jadwal-kegiatan', 'manage-jadwal-kegiatan-pimpinan'], // optional
        'icon' => 'ti ti-calendar-event',
    ],
    [
        'title' => 'Jadwal Kegiatan LLDIKTI',
        'route' => 'jadwal-kegiatan.data',
        'icon' => 'ti ti-calendar-event',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-jadwal-kegiatan', // optional
    ],
    [
        'title' => 'Jadwal Kegiatan Pimpinan',
        'route' => 'jadwal-kegiatan-pimpinan.index',
        'icon' => 'ti ti-calendar-event',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-jadwal-kegiatan-pimpinan', // optional
    ],
    [
        'section' => 'Buku Register Pelayanan Informasi Publik',
        'permission' => [
            'manage-kategori-informasi',
            'manage-buku-register-pelayanan-informasi-publik',
        ], // optional
        'icon' => 'ti ti-bookmarks',
    ],
    [
        'title' => 'Kategori Informasi',
        'route' => 'kategori-informasi.index',
        'icon' => 'ti ti-info-hexagon',
        // 'roles' => [1], // optional
        'permission' => 'manage-kategori-informasi', // optional
    ],
    [
        'title' => 'Data Buku Register',
        'route' => 'buku-register-pelayanan-informasi-publik.index',
        'icon' => 'ti ti-bookmarks',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-buku-register-pelayanan-informasi-publik', // optional
    ],
    [
        'section' => 'Master Data',
        'permission' => [
            'manage-kategori-tamu',
            'manage-klasifikasi-layanan',
            'manage-jenis-layanan',
            'manage-platform-pengaduan',
            'manage-status-tindaklanjut',
            'manage-status-pengaduan',
            'manage-tim-kerja',
            'manage-penanggung-jawab-kegiatan',
            'manage-nama-penerima-berkas',
            'manage-tujuan-penerima-berkas',
        ], // optional
        'icon' => 'ti ti-database',
    ],
    [
        'title' => 'Kategori Tamu',
        'route' => 'kategori-tamu.index',
        'icon' => 'ti ti-user',
        // 'roles' => [1], // optional
        'permission' => 'manage-kategori-tamu', // optional
    ],
    [
        'title' => 'Klasifikasi Layanan',
        'route' => 'klasifikasi-layanan.index',
        'icon' => 'ti ti-list-tree',
        // 'roles' => [1], // optional
        'permission' => 'manage-klasifikasi-layanan', // optional
    ],
    [
        'title' => 'Jenis Layanan',
        'route' => 'jenis-layanan.index',
        'icon' => 'ti ti-headset',
        // 'roles' => [1], // optional
        'permission' => 'manage-jenis-layanan', // optional
    ],
    [
        'title' => 'Platform Layanan Informasi',
        'route' => 'platform-pengaduan.index',
        'icon' => 'ti ti-api-app',
        // 'roles' => [1], // optional
        'permission' => 'manage-platform-pengaduan', // optional
    ],
    [
        'title' => 'Status Tindak Lanjut',
        'route' => 'status-tindaklanjut.index',
        'icon' => 'ti ti-abacus',
        // 'roles' => [1], // optional
        'permission' => 'manage-status-tindaklanjut', // optional
    ],
    [
        'title' => 'Status Layanan Informasi',
        'route' => 'status-pengaduan.index',
        'icon' => 'ti ti-progress-help',
        // 'roles' => [1], // optional
        'permission' => 'manage-status-pengaduan', // optional
    ],
    [
        'title' => 'PIC Tim Kerja',
        'route' => 'tim-kerja.index',
        'icon' => 'ti ti-users',
        // 'roles' => [1], // optional
        'permission' => 'manage-tim-kerja', // optional
    ],
    [
        'title' => 'PJ Kegiatan',
        'route' => 'penanggung-jawab-kegiatan.index',
        'icon' => 'ti ti-user-exclamation',
        // 'roles' => [1], // optional
        'permission' => 'manage-penanggung-jawab-kegiatan', // optional
    ],
    [
        'title' => 'Nama Penerima Berkas',
        'route' => 'nama-penerima-berkas.index',
        'icon' => 'ti ti-file-info',
        // 'roles' => [1], // optional
        'permission' => 'manage-nama-penerima-berkas', // optional
    ],
    [
        'title' => 'Tujuan Penerima Berkas',
        'route' => 'tujuan-penerima-berkas.index',
        'icon' => 'ti ti-file-info',
        // 'roles' => [1], // optional
        'permission' => 'manage-tujuan-penerima-berkas', // optional
    ],
    [
        'section' => 'Manajemen Pengguna',
        'permission' => [
            'view-permissions',
            'manage-roles',
            'manage-users',
        ], // optional
        'icon' => 'ti ti-users',
    ],
    [
        'title' => 'Hak Akses',
        'route' => 'permissions.index',
        'icon' => 'ti ti-lock',
        // 'roles' => [1], // optional
        'permission' => 'view-permissions', // optional
    ],
    [
        'title' => 'Role',
        'route' => 'roles.index',
        'icon' => 'ti ti-shield-check',
        // 'roles' => [1], // optional
        'permission' => 'manage-roles', // optional
    ],
    [
        'title' => 'Pengguna',
        'route' => 'users.index',
        'icon' => 'ti ti-users-group',
        // 'roles' => [1], // optional
        'permission' => 'manage-users', // optional
    ],
    [
        'section' => 'Sistem',
        'roles' => [1], // optional
        'icon' => 'ti ti-settings',
    ],
    [
        'title' => 'Backup Database',
        'route' => 'backup.index',
        'icon' => 'ti ti-database',
        'roles' => [1], // optional
        // 'permission' => 'manage-backup', // optional
    ],
    [
        'section' => 'Log Aktivitas',
        'roles' => [1], // optional
        'permission' => ['manage-history-hapus-layanan'], // optional
        'icon' => 'ti ti-activity',
    ],
    [
        'title' => 'Log Aktivitas Layanan',
        'route' => 'log-aktivitas-layanan.index',
        'icon' => 'ti ti-logs',
        'roles' => [1], // optional
    ],
    [
        'title' => 'History Hapus Layanan',
        'route' => 'history-hapus-layanan.index',
        'icon' => 'ti ti-recycle',
        'permission' => 'manage-history-hapus-layanan', // optional
    ],
    [
        'section' => 'Panduan Pengguna',
        'permission' => ['manage-panduan'], // optional
        'icon' => 'ti ti-book',
    ],
    [
        'title' => 'Panduan',
        'route' => 'panduan.index',
        'icon' => 'ti ti-book',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        // 'permission' => 'view-panduan', // optional
    ],
];
