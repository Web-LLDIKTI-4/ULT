<?php

return [
    [
        'type' => 'nosection',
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
        'type' => 'section',
        'title' => 'Data Layanan ULT',
        'route' => 'ult.index',
        'icon' => 'ti ti-database',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-ult', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Berkas ULT',
        'route' => 'penerimaan-berkas-ult.index',
        'icon' => 'ti ti-files',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-penerimaan-berkas-ult', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Berkas Non ULT',
        'route' => 'penerimaan-berkas-non-ult.index',
        'icon' => 'ti ti-files',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-penerimaan-berkas-non-ult', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Antrian',
        'route' => 'antrian.index',
        'icon' => 'ti ti-refresh-dot',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-antrian', // optional
    ],
    [
        'type' => 'section',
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
        'type' => 'section',
        'title' => 'Data Layanan Informasi',
        'route' => 'pengaduan.index',
        'icon' => 'ti ti-database',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-pengaduan', // optional
    ],
    [
        'type' => 'section',
        'section' => 'Audiensi',
        'permission' => ['manage-rekapitulasi-audiensi'], // optional
        'icon' => 'ti ti-brand-hipchat',
    ],
    [
        'type' => 'section',
        'title' => 'Data Audiensi',
        'route' => 'rekapitulasi-audiensi.index',
        'icon' => 'ti ti-report',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-rekapitulasi-audiensi', // optional
    ],
    [
        'type' => 'section',
        'section' => 'Rapat',
        'permission' => ['manage-notulensi-rapat'], // optional
        'icon' => 'ti ti-users-group',
    ],
    [
        'type' => 'section',
        'title' => 'Data Notulensi Rapat',
        'route' => 'notulensi-rapat.index',
        'icon' => 'ti ti-report',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-notulensi-rapat', // optional
    ],
    [
        'section' => 'Jadwal Kegiatan',
        'permission' => ['manage-jadwal-kegiatan', 'manage-jadwal-kegiatan-pimpinan'], // optional
        'icon' => 'ti ti-calendar-event',
    ],
    [
        'type' => 'section',
        'title' => 'Jadwal Kegiatan LLDIKTI',
        'route' => 'jadwal-kegiatan.data',
        'icon' => 'ti ti-calendar-event',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-jadwal-kegiatan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Jadwal Kegiatan Pimpinan',
        'route' => 'jadwal-kegiatan-pimpinan.index',
        'icon' => 'ti ti-calendar-event',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-jadwal-kegiatan-pimpinan', // optional
    ],
    [
        'section' => 'Kontak',
        'permission' => ['manage-kontak-pimpinan-pt'], // optional
        'icon' => 'ti ti-school',
    ],
    [
        'type' => 'section',
        'title' => 'Kontak Pimpinan PT',
        'route' => 'kontak-pimpinan-pt.index',
        'icon' => 'ti ti-briefcase',
        // 'roles' => [1, 2, 3, 4, 5, 7], // optional
        'permission' => 'manage-kontak-pimpinan-pt', // optional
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
        'type' => 'section',
        'title' => 'Kategori Informasi',
        'route' => 'kategori-informasi.index',
        'icon' => 'ti ti-info-hexagon',
        // 'roles' => [1], // optional
        'permission' => 'manage-kategori-informasi', // optional
    ],
    [
        'type' => 'section',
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
            'manage-standar-pelayanan',
            'manage-jenis-layanan',
            'manage-platform-pengaduan',
            'manage-status-tindaklanjut',
            'manage-status-pengaduan',
            'manage-tim-kerja',
            'manage-penanggung-jawab-kegiatan',
            'manage-nama-penerima-berkas',
            'manage-tujuan-penerima-berkas',
            'manage-perguruan-tinggi',
        ], // optional
        'icon' => 'ti ti-database',
    ],
    [
        'type' => 'section',
        'title' => 'Kategori Tamu',
        'route' => 'kategori-tamu.index',
        'icon' => 'ti ti-user',
        // 'roles' => [1], // optional
        'permission' => 'manage-kategori-tamu', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Klasifikasi Layanan',
        'route' => 'klasifikasi-layanan.index',
        'icon' => 'ti ti-list-tree',
        // 'roles' => [1], // optional
        'permission' => 'manage-klasifikasi-layanan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Standar Pelayanan Publik',
        'route' => 'standar-pelayanan.index',
        'icon' => 'ti ti-certificate',
        'permission' => 'manage-standar-pelayanan',
    ],
    [
        'type' => 'section',
        'title' => 'Jenis Layanan',
        'route' => 'jenis-layanan.index',
        'icon' => 'ti ti-headset',
        // 'roles' => [1], // optional
        'permission' => 'manage-jenis-layanan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Platform Layanan Informasi',
        'route' => 'platform-pengaduan.index',
        'icon' => 'ti ti-api-app',
        // 'roles' => [1], // optional
        'permission' => 'manage-platform-pengaduan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Status Tindak Lanjut',
        'route' => 'status-tindaklanjut.index',
        'icon' => 'ti ti-abacus',
        // 'roles' => [1], // optional
        'permission' => 'manage-status-tindaklanjut', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Status Layanan Informasi',
        'route' => 'status-pengaduan.index',
        'icon' => 'ti ti-progress-help',
        // 'roles' => [1], // optional
        'permission' => 'manage-status-pengaduan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'PIC Tim Kerja',
        'route' => 'tim-kerja.index',
        'icon' => 'ti ti-users',
        // 'roles' => [1], // optional
        'permission' => 'manage-tim-kerja', // optional
    ],
    [
        'type' => 'section',
        'title' => 'PJ Kegiatan',
        'route' => 'penanggung-jawab-kegiatan.index',
        'icon' => 'ti ti-user-exclamation',
        // 'roles' => [1], // optional
        'permission' => 'manage-penanggung-jawab-kegiatan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Nama Penerima Berkas',
        'route' => 'nama-penerima-berkas.index',
        'icon' => 'ti ti-file-info',
        // 'roles' => [1], // optional
        'permission' => 'manage-nama-penerima-berkas', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Tujuan Penerima Berkas',
        'route' => 'tujuan-penerima-berkas.index',
        'icon' => 'ti ti-file-info',
        // 'roles' => [1], // optional
        'permission' => 'manage-tujuan-penerima-berkas', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Perguruan Tinggi',
        'route' => 'perguruan-tinggi.index',
        'icon' => 'ti ti-building',
        // 'roles' => [1], // optional
        'permission' => 'manage-perguruan-tinggi', // optional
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
        'type' => 'section',
        'title' => 'Hak Akses',
        'route' => 'permissions.index',
        'icon' => 'ti ti-lock',
        'roles' => [1], // route-nya juga khusus Superadmin
        'permission' => 'view-permissions', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Role',
        'route' => 'roles.index',
        'icon' => 'ti ti-shield-check',
        // 'roles' => [1], // optional
        'permission' => 'manage-roles', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Pengguna',
        'route' => 'users.index',
        'icon' => 'ti ti-users-group',
        // 'roles' => [1], // optional
        'permission' => 'manage-users', // optional
    ],
    // [
    //     'section' => 'Sistem',
    //     'roles' => [1], // optional
    //     'icon' => 'ti ti-settings',
    // ],
    [
        'type' => 'nosection',
        'title' => 'Backup Database',
        'route' => 'backup.index',
        'icon' => 'ti ti-database',
        'roles' => [1], // optional
        // 'permission' => 'manage-backup', // optional
    ],
    [
        'section' => 'Log Aktivitas',
        'permission' => [
            'view-permissions',
            'manage-history-hapus-layanan',
            'manage-log-pengguna',
        ], // optional
        'icon' => 'ti ti-activity',
    ],
    [
        'type' => 'section',
        'title' => 'Log Aktivitas Layanan',
        'route' => 'log-aktivitas-layanan.index',
        'icon' => 'ti ti-logs',
        'roles' => [1], // route-nya juga khusus Superadmin
        'permission' => 'view-permissions',
    ],
    [
        'type' => 'section',
        'title' => 'History Hapus Layanan',
        'route' => 'history-hapus-layanan.index',
        'icon' => 'ti ti-recycle',
        'permission' => 'manage-history-hapus-layanan', // optional
    ],
    [
        'type' => 'section',
        'title' => 'Aktivitas Pengguna',
        'route' => 'log-pengguna.index',
        'icon' => 'ti ti-user-cog',
        'permission' => 'manage-log-pengguna', // optional
    ],
    [
        'type' => 'nosection',
        'title' => 'FAQ',
        'route' => 'faq.index',
        'icon' => 'ti ti-help-circle',
        'permission' => 'manage-faq',
    ],
    // [
    //     'section' => 'Panduan Pengguna',
    //     'permission' => ['manage-panduan'], // optional
    //     'icon' => 'ti ti-book',
    // ],
    [
        'type' => 'nosection',
        'title' => 'Panduan',
        'route' => 'panduan.index',
        'icon' => 'ti ti-book',
        'permission' => 'manage-panduan',
    ],
];
