<?php

use Illuminate\Support\Facades\Route;

//  Route yang dapat diakses jika user belum login
Route::get('/', function () {
    $user = auth()->user();
    // Jika user memiliki role
    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->roles && $user->roleid) {
        return redirect()->route('dashboard.index');
        // switch ($user->roleid) {
        //     case 1: // SUPERADMIN
        //     case 2: // Sekretaris
        //     case 3: // Operator pengaduan
        //     case 4: // Operator ULT
        //     case 5: // KABAG
        //     case 7: // Admin Pengaduan dan ULT
        //         return redirect()->route('dashboard.index');
        //     default:
        //         return redirect()->route('pengusul.index');
        // }
    }
})->name('index');

// Halaman Publik
Route::get('jadwal-kegiatan-tampil', [\App\Http\Controllers\JadwalKegiatanController::class, 'tampil'])->name('jadwal-kegiatan.tampil');
Route::get('jadwal-kegiatan-tampil/get-data', [\App\Http\Controllers\JadwalKegiatanController::class, 'getTampilData'])->name('jadwal-kegiatan.tampil.getData');
Route::get('layanan-ult/qrcode/{id}/show', [\App\Http\Controllers\LayananULTController::class, 'showQRCode'])->name('layanan-ult.qrcode.show');
Route::get('layanan-ult/{id}/preview-tanda-terima', [\App\Http\Controllers\LayananULTController::class, 'previewTandaTerima'])->name('layanan-ult.preview-tanda-terima');
Route::get('tanda-terima/{id}/download', [\App\Http\Controllers\TandaTerimaController::class, 'show'])->name('tanda-terima.download');

// Print Antrian
Route::get('antrian/print', [\App\Http\Controllers\PrintAntrianController::class, 'index'])->name('antrian.print.index');
Route::match(['GET', 'POST'], 'antrian/print/struk', [\App\Http\Controllers\PrintAntrianController::class, 'printStruk'])->name('antrian.print.struk');

// Ruang Tunggu
Route::get('antrian/ruang-tunggu', [\App\Http\Controllers\RuangTungguController::class, 'index'])->name('antrian.ruang-tunggu.index');
Route::get('antrian/ruang-tunggu/get-data', [\App\Http\Controllers\RuangTungguController::class, 'getData'])->name('antrian.ruang-tunggu.getData');

Route::middleware('guest')->group(function () {
    // Login Routes (accessible without login)
    Route::get('login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
    Route::post('login', [\App\Http\Controllers\AuthController::class, 'authenticate'])->name('login.authenticate');

    // Register Routes (accessible without login)
    Route::get('register', [\App\Http\Controllers\RegisterController::class, 'index'])->name('register.index');
    Route::post('register', [\App\Http\Controllers\RegisterController::class, 'store'])->name('register.store');

    // Email Verification Routes (accessible without login)
    Route::get('/email/verify', [\App\Http\Controllers\CustomEmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\CustomEmailVerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/verification-notification', [\App\Http\Controllers\CustomEmailVerificationController::class, 'resend'])->name('verification.send');

    // Forgot Password Routes (accessible without login)
    Route::get('forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'index'])->name('forgot-password.index');
    Route::post('forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'store'])->name('forgot-password.email');
    Route::get('forgot-password/reset/{token}', [\App\Http\Controllers\ForgotPasswordController::class, 'show'])->name('password.reset');
    Route::put('forgot-password/reset', [\App\Http\Controllers\ForgotPasswordController::class, 'update'])->name('forgot-password.update');
});

//  Route yang dapat diakses jika user sudah login
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/faq', [\App\Http\Controllers\FaqController::class, 'daftar'])->name('dashboard.faq');
    Route::get('/dashboard/faq/{faq}/file', [\App\Http\Controllers\FaqController::class, 'file'])->name('dashboard.faq.file');

    // Notification Routes
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index']);
    Route::get('/notifications/check-new', [\App\Http\Controllers\NotificationController::class, 'checkNew']);
    Route::get('/notifications/create', [\App\Http\Controllers\NotificationController::class, 'create']);
    Route::patch('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::patch('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/read-delete', [\App\Http\Controllers\NotificationController::class, 'deleteAllRead']);
    // Endpoint untuk mengambil jumlah unread notifikasi user yang sedang login
    Route::get('/notifications/unread-count', function () {
        return response()->json([
            'unread_count' => auth()->user()->notifications()->where('is_read', false)->count(),
        ]);
    })->middleware('auth')->name('notifications.unread_count');

    // Profile Routes
    Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::get('foto-profil/{user}', [\App\Http\Controllers\ProfileController::class, 'foto'])->name('foto-profil');
    Route::put('profile/{id}', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Change Password Routes
    Route::get('change-password', [\App\Http\Controllers\ChangePasswordController::class, 'index'])->name('change-password.index');
    Route::put('change-password/{id}', [\App\Http\Controllers\ChangePasswordController::class, 'update'])->name('change-password.update');

    // Backup Routes - hanya untuk superadmin (roleid = 1)
    Route::middleware('role:1')->group(function () {
        Route::get('backup', [\App\Http\Controllers\BackupController::class, 'index'])->name('backup.index');
        Route::post('backup/create', [\App\Http\Controllers\BackupController::class, 'create'])->name('backup.create');
        Route::get('backup/download/{filename}', [\App\Http\Controllers\BackupController::class, 'download'])
            ->name('backup.download')
            ->where('filename', '.*');
        Route::get('backup/extract/{filename}', [\App\Http\Controllers\BackupController::class, 'extract'])->name('backup.extract')->where('filename', '.*');
        Route::delete('backup/{filename}', [\App\Http\Controllers\BackupController::class, 'destroy'])->name('backup.destroy')->where('filename', '.*');
    });
});

//  Route yang dapat diakses jika user sudah login (continued)
Route::middleware('auth')->group(function () {

    // Logout Route
    Route::post('logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

    // Gunakan middleware permission untuk group
    Route::middleware(['permissions:manage-settings', 'role:1'])->group(function () {
        Route::get('settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings/{id}/update', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
    });

    // Hak Akses
    Route::middleware(['permissions:view-permissions', 'role:1'])->group(function () {
        Route::get('permissions', [\App\Http\Controllers\PermissionsController::class, 'index'])->name('permissions.index');
        Route::get('permissions/get-data', [\App\Http\Controllers\PermissionsController::class, 'getData'])->name('permissions.getData');

        // Log Aktivitas Layanan
        Route::get('log-aktivitas-layanan', [\App\Http\Controllers\LogAktivitasLayananController::class, 'index'])->name('log-aktivitas-layanan.index');
    });

    // Role Management
    Route::middleware('permissions:manage-roles')->group(function () {
        Route::get('roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/get-data', [\App\Http\Controllers\RoleController::class, 'getData'])->name('roles.getData');
        Route::get('roles/create', [\App\Http\Controllers\RoleController::class, 'create'])->name('roles.create');
        Route::post('roles/store', [\App\Http\Controllers\RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}', [\App\Http\Controllers\RoleController::class, 'show'])->name('roles.show');
        Route::get('roles/{id}/edit', [\App\Http\Controllers\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{id}/update', [\App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{id}/delete', [\App\Http\Controllers\RoleController::class, 'destroy'])->name('roles.destroy');
    });

    // User Management
    Route::middleware('permissions:manage-users')->group(function () {
        Route::get('users', [\App\Http\Controllers\UsersController::class, 'index'])->name('users.index');
        Route::get('users/get-data', [\App\Http\Controllers\UsersController::class, 'getData'])->name('users.getData');
        Route::get('users/pengusul', [\App\Http\Controllers\UsersController::class, 'pengusul'])->name('users.pengusul');
        Route::get('users/create', [\App\Http\Controllers\UsersController::class, 'create'])->name('users.create');
        Route::post('users/store', [\App\Http\Controllers\UsersController::class, 'store'])->name('users.store');
        Route::get('users/{id}/edit', [\App\Http\Controllers\UsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{id}/update', [\App\Http\Controllers\UsersController::class, 'update'])->name('users.update');
        Route::put('users/{id}/update-status', [\App\Http\Controllers\UsersController::class, 'update_status'])->name('users.update_status');
        Route::get('users/{id}/show', [\App\Http\Controllers\UsersController::class, 'show'])->name('users.show');
        Route::delete('users/{id}/delete', [\App\Http\Controllers\UsersController::class, 'destroy'])->name('users.destroy');
        Route::get('users/{user}/transfer', [\App\Http\Controllers\TransferDataPenggunaController::class, 'show'])->name('users.transferSummary');
        Route::post('users/{user}/transfer', [\App\Http\Controllers\TransferDataPenggunaController::class, 'store'])->name('users.transfer');
    });

    // Panduan Management
    Route::middleware('permissions:manage-panduan')->group(function () {
        Route::get('panduan', [\App\Http\Controllers\PanduanController::class, 'index'])->name('panduan.index');
        Route::get('panduan/get-data', [\App\Http\Controllers\PanduanController::class, 'getData'])->name('panduan.getData');
        Route::get('panduan/{id}/show', [\App\Http\Controllers\PanduanController::class, 'show'])->name('panduan.show');
        Route::get('panduan/{id}/file', [\App\Http\Controllers\PanduanController::class, 'file'])->name('panduan.file');
        Route::get('panduan/create', [\App\Http\Controllers\PanduanController::class, 'create'])->name('panduan.create');
        Route::post('panduan/store', [\App\Http\Controllers\PanduanController::class, 'store'])->name('panduan.store');
        Route::get('panduan/{id}/edit', [\App\Http\Controllers\PanduanController::class, 'edit'])->name('panduan.edit');
        Route::put('panduan/{id}/update', [\App\Http\Controllers\PanduanController::class, 'update'])->name('panduan.update');
        Route::delete('panduan/{id}/delete', [\App\Http\Controllers\PanduanController::class, 'destroy'])->name('panduan.destroy');
        Route::post('panduan/import', [\App\Http\Controllers\PanduanController::class, 'import'])->name('panduan.import');
        Route::get('panduan/export', [\App\Http\Controllers\PanduanController::class, 'export'])->name('panduan.export');
    });

    // Jadwal Kegiatan Management
    Route::middleware('permissions:manage-jadwal-kegiatan')->group(function () {
        Route::get('jadwal-kegiatan', [\App\Http\Controllers\JadwalKegiatanController::class, 'index'])->name('jadwal-kegiatan.index');
        Route::get('jadwal-kegiatan/data', [\App\Http\Controllers\JadwalKegiatanController::class, 'showAll'])->name('jadwal-kegiatan.data');
        Route::get('jadwal-kegiatan/get-data', [\App\Http\Controllers\JadwalKegiatanController::class, 'getData'])->name('jadwal-kegiatan.getData');
        Route::get('jadwal-kegiatan/{id}/show', [\App\Http\Controllers\JadwalKegiatanController::class, 'show'])->name('jadwal-kegiatan.show');
        Route::get('jadwal-kegiatan/create', [\App\Http\Controllers\JadwalKegiatanController::class, 'create'])->name('jadwal-kegiatan.create');
        Route::post('jadwal-kegiatan/store', [\App\Http\Controllers\JadwalKegiatanController::class, 'store'])->name('jadwal-kegiatan.store');
        Route::get('jadwal-kegiatan/{id}/edit', [\App\Http\Controllers\JadwalKegiatanController::class, 'edit'])->name('jadwal-kegiatan.edit');
        Route::put('jadwal-kegiatan/{id}/update', [\App\Http\Controllers\JadwalKegiatanController::class, 'update'])->name('jadwal-kegiatan.update');
        Route::delete('jadwal-kegiatan/{id}/delete', [\App\Http\Controllers\JadwalKegiatanController::class, 'destroy'])->name('jadwal-kegiatan.destroy');
    });

    // Jadwal Kegiatan Pimpinan Management
    Route::middleware('permissions:manage-jadwal-kegiatan-pimpinan')->group(function () {
        Route::get('jadwal-kegiatan-pimpinan', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'index'])->name('jadwal-kegiatan-pimpinan.index');
        Route::get('jadwal-kegiatan-pimpinan/get-data', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'getData'])->name('jadwal-kegiatan-pimpinan.getData');
        Route::get('jadwal-kegiatan-pimpinan/{id}/show', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'show'])->name('jadwal-kegiatan-pimpinan.show');
        Route::get('jadwal-kegiatan-pimpinan/create', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'create'])->name('jadwal-kegiatan-pimpinan.create');
        Route::post('jadwal-kegiatan-pimpinan/store', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'store'])->name('jadwal-kegiatan-pimpinan.store');
        Route::get('jadwal-kegiatan-pimpinan/{id}/edit', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'edit'])->name('jadwal-kegiatan-pimpinan.edit');
        Route::put('jadwal-kegiatan-pimpinan/{id}/update', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'update'])->name('jadwal-kegiatan-pimpinan.update');
        Route::delete('jadwal-kegiatan-pimpinan/{id}/delete', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'destroy'])->name('jadwal-kegiatan-pimpinan.destroy');
        Route::get('jadwal-kegiatan-pimpinan/export', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'export'])->name('jadwal-kegiatan-pimpinan.export');
        Route::post('jadwal-kegiatan-pimpinan/import', [\App\Http\Controllers\JadwalKegiatanPimpinanController::class, 'import'])->name('jadwal-kegiatan-pimpinan.import');
    });

    // Penanggung Jawab Kegiatan Management
    Route::middleware('permissions:manage-penanggung-jawab-kegiatan')->group(function () {
        Route::get('penanggung-jawab-kegiatan', [\App\Http\Controllers\PJKegiatanController::class, 'index'])->name('penanggung-jawab-kegiatan.index');
        Route::get('penanggung-jawab-kegiatan/get-data', [\App\Http\Controllers\PJKegiatanController::class, 'getData'])->name('penanggung-jawab-kegiatan.getData');
        Route::get('penanggung-jawab-kegiatan/create', [\App\Http\Controllers\PJKegiatanController::class, 'create'])->name('penanggung-jawab-kegiatan.create');
        Route::post('penanggung-jawab-kegiatan/store', [\App\Http\Controllers\PJKegiatanController::class, 'store'])->name('penanggung-jawab-kegiatan.store');
        Route::get('penanggung-jawab-kegiatan/{id}/edit', [\App\Http\Controllers\PJKegiatanController::class, 'edit'])->name('penanggung-jawab-kegiatan.edit');
        Route::put('penanggung-jawab-kegiatan/{id}/update', [\App\Http\Controllers\PJKegiatanController::class, 'update'])->name('penanggung-jawab-kegiatan.update');
        Route::delete('penanggung-jawab-kegiatan/{id}/delete', [\App\Http\Controllers\PJKegiatanController::class, 'destroy'])->name('penanggung-jawab-kegiatan.destroy');
    });

    // Pengajuan Audiensi Management
    Route::middleware('permissions:manage-pengajuan')->group(function () {
        Route::get('pengajuan', [\App\Http\Controllers\PengajuanAudiensiController::class, 'index'])->name('pengajuan.index');
        Route::get('pengajuan/{id}/show', [\App\Http\Controllers\PengajuanAudiensiController::class, 'showPengajuan'])->name('pengajuan.show');
        Route::get('pengajuan/{id}/edit', [\App\Http\Controllers\PengajuanAudiensiController::class, 'edit'])->name('pengajuan.edit');
        Route::put('pengajuan/{id}/update', [\App\Http\Controllers\PengajuanAudiensiController::class, 'update'])->name('pengajuan.update');
        Route::post('pengajuan/import', [\App\Http\Controllers\PengajuanAudiensiController::class, 'import'])->name('pengajuan.import');
        Route::get('pengajuan/export', [\App\Http\Controllers\PengajuanAudiensiController::class, 'export'])->name('pengajuan.export');
    });

    // Kategori Tamu Management
    Route::middleware('permissions:manage-kategori-tamu')->group(function () {
        Route::get('kategori-tamu', [\App\Http\Controllers\KategoriTamuController::class, 'index'])->name('kategori-tamu.index');
        Route::get('kategori-tamu/get-data', [\App\Http\Controllers\KategoriTamuController::class, 'getData'])->name('kategori-tamu.getData');
        Route::get('kategori-tamu/create', [\App\Http\Controllers\KategoriTamuController::class, 'create'])->name('kategori-tamu.create');
        Route::post('kategori-tamu/store', [\App\Http\Controllers\KategoriTamuController::class, 'store'])->name('kategori-tamu.store');
        Route::get('kategori-tamu/{id}/edit', [\App\Http\Controllers\KategoriTamuController::class, 'edit'])->name('kategori-tamu.edit');
        Route::put('kategori-tamu/{id}/update', [\App\Http\Controllers\KategoriTamuController::class, 'update'])->name('kategori-tamu.update');
        Route::delete('kategori-tamu/{id}/delete', [\App\Http\Controllers\KategoriTamuController::class, 'destroy'])->name('kategori-tamu.destroy');
    });

    // Kategori Informasi Management
    Route::middleware('permissions:manage-kategori-informasi')->group(function () {
        Route::get('kategori-informasi', [\App\Http\Controllers\KategoriInformasiController::class, 'index'])->name('kategori-informasi.index');
        Route::get('kategori-informasi/get-data', [\App\Http\Controllers\KategoriInformasiController::class, 'getData'])->name('kategori-informasi.getData');
        Route::get('kategori-informasi/create', [\App\Http\Controllers\KategoriInformasiController::class, 'create'])->name('kategori-informasi.create');
        Route::post('kategori-informasi/store', [\App\Http\Controllers\KategoriInformasiController::class, 'store'])->name('kategori-informasi.store');
        Route::get('kategori-informasi/{id}/edit', [\App\Http\Controllers\KategoriInformasiController::class, 'edit'])->name('kategori-informasi.edit');
        Route::put('kategori-informasi/{id}/update', [\App\Http\Controllers\KategoriInformasiController::class, 'update'])->name('kategori-informasi.update');
        Route::delete('kategori-informasi/{id}/delete', [\App\Http\Controllers\KategoriInformasiController::class, 'destroy'])->name('kategori-informasi.destroy');
    });

    // Platform Pengaduan Management
    Route::middleware('permissions:manage-platform-pengaduan')->group(function () {
        Route::get('platform-pengaduan', [\App\Http\Controllers\PlatformPengaduanController::class, 'index'])->name('platform-pengaduan.index');
        Route::get('platform-pengaduan/get-data', [\App\Http\Controllers\PlatformPengaduanController::class, 'getData'])->name('platform-pengaduan.getData');
        Route::get('platform-pengaduan/create', [\App\Http\Controllers\PlatformPengaduanController::class, 'create'])->name('platform-pengaduan.create');
        Route::post('platform-pengaduan/store', [\App\Http\Controllers\PlatformPengaduanController::class, 'store'])->name('platform-pengaduan.store');
        Route::get('platform-pengaduan/{id}/edit', [\App\Http\Controllers\PlatformPengaduanController::class, 'edit'])->name('platform-pengaduan.edit');
        Route::put('platform-pengaduan/{id}/update', [\App\Http\Controllers\PlatformPengaduanController::class, 'update'])->name('platform-pengaduan.update');
        Route::delete('platform-pengaduan/{id}/delete', [\App\Http\Controllers\PlatformPengaduanController::class, 'destroy'])->name('platform-pengaduan.destroy');
    });

    // Klasifikasi Layanan Management
    Route::middleware('permissions:manage-klasifikasi-layanan')->group(function () {
        Route::get('klasifikasi-layanan', [\App\Http\Controllers\KlasifikasiLayananController::class, 'index'])->name('klasifikasi-layanan.index');
        Route::get('klasifikasi-layanan/get-data', [\App\Http\Controllers\KlasifikasiLayananController::class, 'getData'])->name('klasifikasi-layanan.getData');
        Route::get('klasifikasi-layanan/create', [\App\Http\Controllers\KlasifikasiLayananController::class, 'create'])->name('klasifikasi-layanan.create');
        Route::post('klasifikasi-layanan/store', [\App\Http\Controllers\KlasifikasiLayananController::class, 'store'])->name('klasifikasi-layanan.store');
        Route::get('klasifikasi-layanan/{id}/edit', [\App\Http\Controllers\KlasifikasiLayananController::class, 'edit'])->name('klasifikasi-layanan.edit');
        Route::put('klasifikasi-layanan/{id}/update', [\App\Http\Controllers\KlasifikasiLayananController::class, 'update'])->name('klasifikasi-layanan.update');
        Route::delete('klasifikasi-layanan/{id}/delete', [\App\Http\Controllers\KlasifikasiLayananController::class, 'destroy'])->name('klasifikasi-layanan.destroy');
    });

    // FAQ Management
    Route::middleware('permissions:manage-faq')->group(function () {
        Route::get('faq', [\App\Http\Controllers\FaqController::class, 'index'])->name('faq.index');
        Route::get('faq/get-data', [\App\Http\Controllers\FaqController::class, 'getData'])->name('faq.getData');
        Route::get('faq/create', [\App\Http\Controllers\FaqController::class, 'create'])->name('faq.create');
        Route::post('faq/store', [\App\Http\Controllers\FaqController::class, 'store'])->name('faq.store');
        Route::get('faq/{faq}/edit', [\App\Http\Controllers\FaqController::class, 'edit'])->name('faq.edit');
        Route::put('faq/{faq}/update', [\App\Http\Controllers\FaqController::class, 'update'])->name('faq.update');
        Route::delete('faq/{faq}/delete', [\App\Http\Controllers\FaqController::class, 'destroy'])->name('faq.destroy');
    });

    // Standar Pelayanan Publik Management
    Route::middleware('permissions:manage-standar-pelayanan')->group(function () {
        Route::get('standar-pelayanan', [\App\Http\Controllers\StandarPelayananController::class, 'index'])->name('standar-pelayanan.index');
        Route::get('standar-pelayanan/get-data', [\App\Http\Controllers\StandarPelayananController::class, 'getData'])->name('standar-pelayanan.getData');
        Route::get('standar-pelayanan/create', [\App\Http\Controllers\StandarPelayananController::class, 'create'])->name('standar-pelayanan.create');
        Route::post('standar-pelayanan/store', [\App\Http\Controllers\StandarPelayananController::class, 'store'])->name('standar-pelayanan.store');
        Route::get('standar-pelayanan/{id}/edit', [\App\Http\Controllers\StandarPelayananController::class, 'edit'])->name('standar-pelayanan.edit');
        Route::put('standar-pelayanan/{id}/update', [\App\Http\Controllers\StandarPelayananController::class, 'update'])->name('standar-pelayanan.update');
        Route::delete('standar-pelayanan/{id}/delete', [\App\Http\Controllers\StandarPelayananController::class, 'destroy'])->name('standar-pelayanan.destroy');
        Route::get('standar-pelayanan/{id}/lihat', [\App\Http\Controllers\StandarPelayananController::class, 'lihat'])->name('standar-pelayanan.lihat');
        Route::get('standar-pelayanan/{id}/unduh', [\App\Http\Controllers\StandarPelayananController::class, 'unduh'])->name('standar-pelayanan.unduh');
    });

    // Jenis Layanan Management
    Route::middleware('permissions:manage-jenis-layanan')->group(function () {
        Route::get('jenis-layanan', [\App\Http\Controllers\JenisLayananController::class, 'index'])->name('jenis-layanan.index');
        Route::get('jenis-layanan/get-data', [\App\Http\Controllers\JenisLayananController::class, 'getData'])->name('jenis-layanan.getData');
        Route::get('jenis-layanan/create', [\App\Http\Controllers\JenisLayananController::class, 'create'])->name('jenis-layanan.create');
        Route::post('jenis-layanan/store', [\App\Http\Controllers\JenisLayananController::class, 'store'])->name('jenis-layanan.store');
        Route::get('jenis-layanan/{id}/edit', [\App\Http\Controllers\JenisLayananController::class, 'edit'])->name('jenis-layanan.edit');
        Route::put('jenis-layanan/{id}/update', [\App\Http\Controllers\JenisLayananController::class, 'update'])->name('jenis-layanan.update');
        Route::delete('jenis-layanan/{id}/delete', [\App\Http\Controllers\JenisLayananController::class, 'destroy'])->name('jenis-layanan.destroy');
    });

    // Status Tindak Lanjut Management
    Route::middleware('permissions:manage-status-tindaklanjut')->group(function () {
        Route::get('status-tindaklanjut', [\App\Http\Controllers\StatusTindakLanjutController::class, 'index'])->name('status-tindaklanjut.index');
        Route::get('status-tindaklanjut/get-data', [\App\Http\Controllers\StatusTindakLanjutController::class, 'getData'])->name('status-tindaklanjut.getData');
        Route::get('status-tindaklanjut/create', [\App\Http\Controllers\StatusTindakLanjutController::class, 'create'])->name('status-tindaklanjut.create');
        Route::post('status-tindaklanjut/store', [\App\Http\Controllers\StatusTindakLanjutController::class, 'store'])->name('status-tindaklanjut.store');
        Route::get('status-tindaklanjut/{id}/edit', [\App\Http\Controllers\StatusTindakLanjutController::class, 'edit'])->name('status-tindaklanjut.edit');
        Route::put('status-tindaklanjut/{id}/update', [\App\Http\Controllers\StatusTindakLanjutController::class, 'update'])->name('status-tindaklanjut.update');
        Route::delete('status-tindaklanjut/{id}/delete', [\App\Http\Controllers\StatusTindakLanjutController::class, 'destroy'])->name('status-tindaklanjut.destroy');
        Route::post('status-tindaklanjut/import', [\App\Http\Controllers\StatusTindakLanjutController::class, 'import'])->name('status-tindaklanjut.import');
        Route::get('status-tindaklanjut/export', [\App\Http\Controllers\StatusTindakLanjutController::class, 'export'])->name('status-tindaklanjut.export');
    });

    // Status Pengaduan Management
    Route::middleware('permissions:manage-status-pengaduan')->group(function () {
        Route::get('status-pengaduan', [\App\Http\Controllers\StatusPengaduanController::class, 'index'])->name('status-pengaduan.index');
        Route::get('status-pengaduan/get-data', [\App\Http\Controllers\StatusPengaduanController::class, 'getData'])->name('status-pengaduan.getData');
        Route::get('status-pengaduan/create', [\App\Http\Controllers\StatusPengaduanController::class, 'create'])->name('status-pengaduan.create');
        Route::post('status-pengaduan/store', [\App\Http\Controllers\StatusPengaduanController::class, 'store'])->name('status-pengaduan.store');
        Route::get('status-pengaduan/{id}/edit', [\App\Http\Controllers\StatusPengaduanController::class, 'edit'])->name('status-pengaduan.edit');
        Route::put('status-pengaduan/{id}/update', [\App\Http\Controllers\StatusPengaduanController::class, 'update'])->name('status-pengaduan.update');
        Route::delete('status-pengaduan/{id}/delete', [\App\Http\Controllers\StatusPengaduanController::class, 'destroy'])->name('status-pengaduan.destroy');
        Route::post('status-pengaduan/import', [\App\Http\Controllers\StatusPengaduanController::class, 'import'])->name('status-pengaduan.import');
        Route::get('status-pengaduan/export', [\App\Http\Controllers\StatusPengaduanController::class, 'export'])->name('status-pengaduan.export');
    });

    // Tim Kerja Management
    Route::middleware('permissions:manage-tim-kerja')->group(function () {
        Route::get('tim-kerja', [\App\Http\Controllers\TimKerjaController::class, 'index'])->name('tim-kerja.index');
        Route::get('tim-kerja/get-data', [\App\Http\Controllers\TimKerjaController::class, 'getData'])->name('tim-kerja.getData');
        Route::get('tim-kerja/create', [\App\Http\Controllers\TimKerjaController::class, 'create'])->name('tim-kerja.create');
        Route::post('tim-kerja/store', [\App\Http\Controllers\TimKerjaController::class, 'store'])->name('tim-kerja.store');
        Route::get('tim-kerja/{id}/edit', [\App\Http\Controllers\TimKerjaController::class, 'edit'])->name('tim-kerja.edit');
        Route::put('tim-kerja/{id}/update', [\App\Http\Controllers\TimKerjaController::class, 'update'])->name('tim-kerja.update');
        Route::delete('tim-kerja/{id}/delete', [\App\Http\Controllers\TimKerjaController::class, 'destroy'])->name('tim-kerja.destroy');
        Route::post('tim-kerja/import', [\App\Http\Controllers\TimKerjaController::class, 'import'])->name('tim-kerja.import');
        Route::get('tim-kerja/export', [\App\Http\Controllers\TimKerjaController::class, 'export'])->name('tim-kerja.export');
    });

    // Pengaduan Management
    Route::middleware('permissions:manage-pengaduan')->group(function () {
        Route::get('pengaduan', [\App\Http\Controllers\PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('pengaduan/get-data', [\App\Http\Controllers\PengaduanController::class, 'getData'])->name('pengaduan.getData');
        Route::get('pengaduan/create', [\App\Http\Controllers\PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('pengaduan/store', [\App\Http\Controllers\PengaduanController::class, 'store'])->name('pengaduan.store');
        Route::get('pengaduan/{id}/edit', [\App\Http\Controllers\PengaduanController::class, 'edit'])->name('pengaduan.edit');
        Route::put('pengaduan/{id}/update', [\App\Http\Controllers\PengaduanController::class, 'update'])->name('pengaduan.update');
        Route::get('pengaduan/{id}/show', [\App\Http\Controllers\PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::get('pengaduan/file-penyelesaian/{id}', [\App\Http\Controllers\PengaduanController::class, 'filePenyelesaian'])->name('pengaduan.filePenyelesaian');
        Route::delete('pengaduan/{id}/delete', [\App\Http\Controllers\PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
        Route::post('pengaduan/import', [\App\Http\Controllers\PengaduanController::class, 'import'])->name('pengaduan.import');
        Route::get('pengaduan/export', [\App\Http\Controllers\PengaduanController::class, 'export'])->name('pengaduan.export');
    });

    // Layanan ULT Management
    Route::middleware('permissions:manage-ult')->group(function () {
        Route::get('ult', [\App\Http\Controllers\LayananULTController::class, 'index'])->name('ult.index');
        Route::get('ult/get-data', [\App\Http\Controllers\LayananULTController::class, 'getData'])->name('ult.getData');
        Route::get('ult/create', [\App\Http\Controllers\LayananULTController::class, 'create'])->name('ult.create');
        Route::post('ult/store', [\App\Http\Controllers\LayananULTController::class, 'store'])->name('ult.store');
        Route::get('ult/{id}/edit', [\App\Http\Controllers\LayananULTController::class, 'edit'])->name('ult.edit');
        Route::put('ult/{id}/update', [\App\Http\Controllers\LayananULTController::class, 'update'])->name('ult.update');
        Route::get('ult/{id}/show', [\App\Http\Controllers\LayananULTController::class, 'show'])->name('ult.show');
        Route::get('ult/file-penyelesaian/{id}', [\App\Http\Controllers\LayananULTController::class, 'filePenyelesaian'])->name('ult.filePenyelesaian');
        Route::delete('ult/{id}/delete', [\App\Http\Controllers\LayananULTController::class, 'destroy'])->name('ult.destroy');
        Route::post('ult/import', [\App\Http\Controllers\LayananULTController::class, 'import'])->name('ult.import');
        Route::get('ult/export', [\App\Http\Controllers\LayananULTController::class, 'export'])->name('ult.export');
    });

    // Penerimaan Berkas ULT Management
    Route::middleware('permissions:manage-penerimaan-berkas-ult')->group(function () {
        Route::get('penerimaan-berkas-ult', [\App\Http\Controllers\PenerimaanBerkasULTController::class, 'index'])->name('penerimaan-berkas-ult.index');
        Route::get('penerimaan-berkas-ult/get-data', [\App\Http\Controllers\PenerimaanBerkasULTController::class, 'getData'])->name('penerimaan-berkas-ult.getData');
        Route::get('penerimaan-berkas-ult/{id}/show', [\App\Http\Controllers\PenerimaanBerkasULTController::class, 'show'])->name('penerimaan-berkas-ult.show');
        Route::get('penerimaan-berkas-ult/file-penyelesaian/{id}', [\App\Http\Controllers\LayananULTController::class, 'filePenyelesaian'])->name('penerimaan-berkas-ult.filePenyelesaian');
        Route::get('penerimaan-berkas-ult/{id}/update-status', [\App\Http\Controllers\PenerimaanBerkasULTController::class, 'updateStatusPenerimaanBerkasULT'])->name('penerimaan-berkas-ult.updateStatus');
        Route::put('penerimaan-berkas-ult/{id}/update-sign-pegawai', [\App\Http\Controllers\PenerimaanBerkasULTController::class, 'updateSignPegawai'])->name('penerimaan-berkas-ult.updateSignPegawai');
    });

    // Penerimaan Berkas Non ULT Management
    Route::middleware('permissions:manage-penerimaan-berkas-non-ult')->group(function () {
        Route::get('penerimaan-berkas-non-ult', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'index'])->name('penerimaan-berkas-non-ult.index');
        Route::get('penerimaan-berkas-non-ult/get-data', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'getData'])->name('penerimaan-berkas-non-ult.getData');
        Route::get('penerimaan-berkas-non-ult/{id}/update-status', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'updateStatusPenerimaanBerkasNonULT'])->name('penerimaan-berkas-non-ult.updateStatus');
        Route::put('penerimaan-berkas-non-ult/{id}/update-sign-pegawai', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'updateSignPegawai'])->name('penerimaan-berkas-non-ult.updateSignPegawai');
        Route::get('penerimaan-berkas-non-ult/{id}/show', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'show'])->name('penerimaan-berkas-non-ult.show');
        Route::get('penerimaan-berkas-non-ult/create', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'create'])->name('penerimaan-berkas-non-ult.create');
        Route::post('penerimaan-berkas-non-ult/store', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'store'])->name('penerimaan-berkas-non-ult.store');
        Route::get('penerimaan-berkas-non-ult/{id}/edit', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'edit'])->name('penerimaan-berkas-non-ult.edit');
        Route::put('penerimaan-berkas-non-ult/{id}/update', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'update'])->name('penerimaan-berkas-non-ult.update');
        Route::delete('penerimaan-berkas-non-ult/{id}/delete', [\App\Http\Controllers\PenerimaanBerkasNonULTController::class, 'destroy'])->name('penerimaan-berkas-non-ult.destroy');
    });

    // Antrian Management
    Route::middleware('permissions:manage-antrian')->group(function () {
        // Antrian
        Route::get('antrian', [\App\Http\Controllers\AntrianController::class, 'index'])->name('antrian.index');
        Route::get('antrian/get-data', [\App\Http\Controllers\AntrianController::class, 'getData'])->name('antrian.getData');
        Route::get('antrian/export', [\App\Http\Controllers\AntrianController::class, 'export'])->name('antrian.export');
        Route::delete('antrian/tampilan', [\App\Http\Controllers\AntrianController::class, 'destroyTampilan'])->name('antrian.tampilan.destroy');
        Route::delete('antrian/{id}/delete', [\App\Http\Controllers\AntrianController::class, 'destroy'])->name('antrian.destroy');

        // Loket
        Route::get('antrian/loket', [\App\Http\Controllers\LoketController::class, 'index'])->name('antrian.loket.index');
        Route::get('antrian/loket/get-data', [\App\Http\Controllers\LoketController::class, 'getData'])->name('antrian.loket.getData');
        Route::get('antrian/loket/create', [\App\Http\Controllers\LoketController::class, 'create'])->name('antrian.loket.create');
        Route::post('antrian/loket/store', [\App\Http\Controllers\LoketController::class, 'store'])->name('antrian.loket.store');
        Route::get('antrian/loket/{id}/edit', [\App\Http\Controllers\LoketController::class, 'edit'])->name('antrian.loket.edit');
        Route::put('antrian/loket/{id}/update', [\App\Http\Controllers\LoketController::class, 'update'])->name('antrian.loket.update');
        Route::get('antrian/loket/called/{id}', [\App\Http\Controllers\LoketController::class, 'called'])->name('antrian.loket.called');
        Route::get('antrian/loket/served/{id}', [\App\Http\Controllers\LoketController::class, 'served'])->name('antrian.loket.served');
        Route::get('antrian/loket/finished/{id}', [\App\Http\Controllers\LoketController::class, 'finish'])->name('antrian.loket.finished');
        Route::delete('antrian/loket/{id}/delete', [\App\Http\Controllers\LoketController::class, 'destroy'])->name('antrian.loket.destroy');

        // Services
        Route::get('antrian/services', [\App\Http\Controllers\ServicesController::class, 'index'])->name('antrian.services.index');
        Route::get('antrian/services/create', [\App\Http\Controllers\ServicesController::class, 'create'])->name('antrian.services.create');
        Route::post('antrian/services/store', [\App\Http\Controllers\ServicesController::class, 'store'])->name('antrian.services.store');
        Route::get('antrian/services/{id}/edit', [\App\Http\Controllers\ServicesController::class, 'edit'])->name('antrian.services.edit');
        Route::put('antrian/services/{id}/update', [\App\Http\Controllers\ServicesController::class, 'update'])->name('antrian.services.update');
        Route::delete('antrian/services/{id}/delete', [\App\Http\Controllers\ServicesController::class, 'destroy'])->name('antrian.services.destroy');
    });

    // Rekapitulasi Audiensi Management
    Route::middleware('permissions:manage-rekapitulasi-audiensi')->group(function () {
        Route::get('rekapitulasi-audiensi', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'index'])->name('rekapitulasi-audiensi.index');
        Route::get('rekapitulasi-audiensi/get-data', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'getData'])->name('rekapitulasi-audiensi.getData');
        Route::get('rekapitulasi-audiensi/create', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'createRekapAudiensi'])->name('rekapitulasi-audiensi.create');
        Route::post('rekapitulasi-audiensi/store', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'storeRekapAudiensi'])->name('rekapitulasi-audiensi.store');
        Route::get('rekapitulasi-audiensi/{id}/show', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'showRekapAudiensi'])->name('rekapitulasi-audiensi.show');
        Route::get('rekapitulasi-audiensi/{id}/edit', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'editRekapAudiensi'])->name('rekapitulasi-audiensi.edit');
        Route::put('rekapitulasi-audiensi/{id}/update', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'updateRekapAudiensi'])->name('rekapitulasi-audiensi.update');
        Route::delete('rekapitulasi-audiensi/{id}/delete', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'destroyRekapAudiensi'])->name('rekapitulasi-audiensi.destroy');
        Route::post('rekapitulasi-audiensi/import', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'importRekapAudiensi'])->name('rekapitulasi-audiensi.import');
        Route::get('rekapitulasi-audiensi/export', [\App\Http\Controllers\RekapitulasiAudiensiController::class, 'exportRekapAudiensi'])->name('rekapitulasi-audiensi.export');
    });

    // Pengusul Routes
    Route::middleware('permissions:pengusul')->group(function () {
        Route::get('pengusul', [\App\Http\Controllers\PengusulController::class, 'index'])->name('pengusul.index');
        Route::get('pengusul/pengajuan/create', [\App\Http\Controllers\PengusulController::class, 'create'])->name('pengusul.pengajuan.create');
        Route::post('pengusul/pengajuan/store', [\App\Http\Controllers\PengusulController::class, 'store'])->name('pengusul.pengajuan.store');
        Route::get('pengusul/pengajuan/{id}/edit', [\App\Http\Controllers\PengusulController::class, 'edit'])->name('pengusul.pengajuan.edit');
        Route::put('pengusul/pengajuan/{id}/update', [\App\Http\Controllers\PengusulController::class, 'update'])->name('pengusul.pengajuan.update');
        Route::get('pengusul/pengajuan/draft', [\App\Http\Controllers\PengusulController::class, 'draft'])->name('pengusul.pengajuan.draft');
        Route::get('pengusul/pengajuan/{id}/ajukan', [\App\Http\Controllers\PengusulController::class, 'ajukan'])->name('pengusul.pengajuan.ajukan');
        Route::get('pengusul/history', [\App\Http\Controllers\PengusulController::class, 'history'])->name('pengusul.history.index');
        Route::get('pengusul/history/{id}', [\App\Http\Controllers\PengusulController::class, 'show'])->name('pengusul.history.show');
        Route::delete('pengusul/pengajuan/{id}/delete', [\App\Http\Controllers\PengusulController::class, 'destroy'])->name('pengusul.pengajuan.destroy');
    });

    // Buku Register Pelayanan Informasi Publik Management
    Route::middleware('permissions:manage-buku-register-pelayanan-informasi-publik')->group(function () {
        Route::get('buku-register-pelayanan-informasi-publik', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'index'])->name('buku-register-pelayanan-informasi-publik.index');
        Route::get('buku-register-pelayanan-informasi-publik/get-data', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'getData'])->name('buku-register-pelayanan-informasi-publik.getData');
        Route::get('buku-register-pelayanan-informasi-publik/create', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'create'])->name('buku-register-pelayanan-informasi-publik.create');
        Route::post('buku-register-pelayanan-informasi-publik/store', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'store'])->name('buku-register-pelayanan-informasi-publik.store');
        Route::get('buku-register-pelayanan-informasi-publik/{id}/edit', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'edit'])->name('buku-register-pelayanan-informasi-publik.edit');
        Route::put('buku-register-pelayanan-informasi-publik/{id}/update', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'update'])->name('buku-register-pelayanan-informasi-publik.update');
        Route::get('buku-register-pelayanan-informasi-publik/{id}/show', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'show'])->name('buku-register-pelayanan-informasi-publik.show');
        Route::delete('buku-register-pelayanan-informasi-publik/{id}/delete', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'destroy'])->name('buku-register-pelayanan-informasi-publik.destroy');
        Route::post('buku-register-pelayanan-informasi-publik/import', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'import'])->name('buku-register-pelayanan-informasi-publik.import');
        Route::get('buku-register-pelayanan-informasi-publik/export', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'export'])->name('buku-register-pelayanan-informasi-publik.export');
    });

    // Nama Penerima Berkas Management
    Route::middleware('permissions:manage-nama-penerima-berkas')->group(function () {
        Route::get('nama-penerima-berkas', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'index'])->name('nama-penerima-berkas.index');
        Route::get('nama-penerima-berkas/get-data', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'getData'])->name('nama-penerima-berkas.getData');
        Route::get('nama-penerima-berkas/create', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'create'])->name('nama-penerima-berkas.create');
        Route::post('nama-penerima-berkas/store', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'store'])->name('nama-penerima-berkas.store');
        Route::get('nama-penerima-berkas/{id}/edit', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'edit'])->name('nama-penerima-berkas.edit');
        Route::put('nama-penerima-berkas/{id}/update', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'update'])->name('nama-penerima-berkas.update');
        Route::delete('nama-penerima-berkas/{id}/delete', [\App\Http\Controllers\NamaPenerimaBerkasController::class, 'destroy'])->name('nama-penerima-berkas.destroy');
    });

    // Tujuan Penerima Berkas Management
    Route::middleware('permissions:manage-tujuan-penerima-berkas')->group(function () {
        Route::get('tujuan-penerima-berkas', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'index'])->name('tujuan-penerima-berkas.index');
        Route::get('tujuan-penerima-berkas/get-data', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'getData'])->name('tujuan-penerima-berkas.getData');
        Route::get('tujuan-penerima-berkas/create', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'create'])->name('tujuan-penerima-berkas.create');
        Route::post('tujuan-penerima-berkas/store', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'store'])->name('tujuan-penerima-berkas.store');
        Route::get('tujuan-penerima-berkas/{id}/edit', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'edit'])->name('tujuan-penerima-berkas.edit');
        Route::put('tujuan-penerima-berkas/{id}/update', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'update'])->name('tujuan-penerima-berkas.update');
        Route::delete('tujuan-penerima-berkas/{id}/delete', [\App\Http\Controllers\TujuanPenerimaBerkasController::class, 'destroy'])->name('tujuan-penerima-berkas.destroy');
    });

    // Manajemen Histori Hapus Layanan
    Route::middleware('permissions:manage-history-hapus-layanan')->group(function () {
        Route::get('history-hapus-layanan', [\App\Http\Controllers\HistoryHapusLayananController::class, 'index'])->name('history-hapus-layanan.index');
        Route::get('history-hapus-layanan/get-data', [\App\Http\Controllers\HistoryHapusLayananController::class, 'getData'])->name('history-hapus-layanan.getData');
        Route::get('history-hapus-layanan/{id}/show', [\App\Http\Controllers\HistoryHapusLayananController::class, 'show'])->name('history-hapus-layanan.show');
        Route::delete('history-hapus-layanan/{id}/delete', [\App\Http\Controllers\HistoryHapusLayananController::class, 'destroy'])->name('history-hapus-layanan.destroy');
    });

    // Manajemen Log Pengguna
    Route::middleware('permissions:manage-log-pengguna')->group(function () {
        Route::get('log-pengguna', [\App\Http\Controllers\LogPenggunaController::class, 'index'])->name('log-pengguna.index');
        Route::get('log-pengguna/get-data', [\App\Http\Controllers\LogPenggunaController::class, 'getData'])->name('log-pengguna.getData');
        Route::get('log-pengguna/{id}/show', [\App\Http\Controllers\LogPenggunaController::class, 'show'])->name('log-pengguna.show');
    });

    // Manajemen Notulensi Rapat
    Route::middleware('permissions:manage-notulensi-rapat')->group(function () {
        Route::get('notulensi-rapat', [\App\Http\Controllers\NotulensiRapatController::class, 'index'])->name('notulensi-rapat.index');
        Route::get('notulensi-rapat/get-data', [\App\Http\Controllers\NotulensiRapatController::class, 'getData'])->name('notulensi-rapat.getData');
        Route::get('notulensi-rapat/create', [\App\Http\Controllers\NotulensiRapatController::class, 'create'])->name('notulensi-rapat.create');
        Route::post('notulensi-rapat/store', [\App\Http\Controllers\NotulensiRapatController::class, 'store'])->name('notulensi-rapat.store');
        Route::get('notulensi-rapat/{id}/edit', [\App\Http\Controllers\NotulensiRapatController::class, 'edit'])->name('notulensi-rapat.edit');
        Route::put('notulensi-rapat/{id}/update', [\App\Http\Controllers\NotulensiRapatController::class, 'update'])->name('notulensi-rapat.update');
        Route::get('notulensi-rapat/{id}/show', [\App\Http\Controllers\NotulensiRapatController::class, 'show'])->name('notulensi-rapat.show');
        Route::get('notulensi-rapat/file-dokumentasi/{id}', [\App\Http\Controllers\NotulensiRapatController::class, 'fileDokumentasi'])->name('notulensi-rapat.fileDokumentasi');
        Route::get('notulensi-rapat/file-rapat/{id}', [\App\Http\Controllers\NotulensiRapatController::class, 'fileRapat'])->name('notulensi-rapat.fileRapat');
        Route::delete('notulensi-rapat/{id}/delete', [\App\Http\Controllers\NotulensiRapatController::class, 'destroy'])->name('notulensi-rapat.destroy');
        Route::delete('notulensi-rapat/delete-file-dokumentasi/{id}', [\App\Http\Controllers\NotulensiRapatController::class, 'deleteFileDokumentasi'])->name('notulensi-rapat.deleteFileDokumentasi');
        Route::delete('notulensi-rapat/delete-file-rapat/{id}', [\App\Http\Controllers\NotulensiRapatController::class, 'deleteFileRapat'])->name('notulensi-rapat.deleteFileRapat');
    });

    // Manajemen Perguruan Tinggi
    Route::middleware('permissions:manage-perguruan-tinggi')->group(function () {
        Route::get('perguruan-tinggi', [\App\Http\Controllers\PerguruanTinggiController::class, 'index'])->name('perguruan-tinggi.index');
        Route::get('perguruan-tinggi/get-data', [\App\Http\Controllers\PerguruanTinggiController::class, 'getData'])->name('perguruan-tinggi.getData');
        Route::post('perguruan-tinggi/sync', [\App\Http\Controllers\PerguruanTinggiController::class, 'sync'])->name('perguruan-tinggi.sync');
        Route::post('perguruan-tinggi/sync-json', [\App\Http\Controllers\PerguruanTinggiController::class, 'syncFromJson'])->name('perguruan-tinggi.sync-json');
    });

    // Manajemen Kontak Pimpinan PT
    Route::middleware('permissions:manage-kontak-pimpinan-pt')->group(function () {
        Route::get('kontak-pimpinan-pt', [\App\Http\Controllers\KontakPimpinanPTController::class, 'index'])->name('kontak-pimpinan-pt.index');
        Route::get('kontak-pimpinan-pt/get-data', [\App\Http\Controllers\KontakPimpinanPTController::class, 'getData'])->name('kontak-pimpinan-pt.getData');
        Route::get('kontak-pimpinan-pt/create', [\App\Http\Controllers\KontakPimpinanPTController::class, 'create'])->name('kontak-pimpinan-pt.create');
        Route::post('kontak-pimpinan-pt/store', [\App\Http\Controllers\KontakPimpinanPTController::class, 'store'])->name('kontak-pimpinan-pt.store');
        Route::get('kontak-pimpinan-pt/{id}/edit', [\App\Http\Controllers\KontakPimpinanPTController::class, 'edit'])->name('kontak-pimpinan-pt.edit');
        Route::put('kontak-pimpinan-pt/{id}/update', [\App\Http\Controllers\KontakPimpinanPTController::class, 'update'])->name('kontak-pimpinan-pt.update');
        Route::post('kontak-pimpinan-pt/import', [\App\Http\Controllers\KontakPimpinanPTController::class, 'import'])->name('kontak-pimpinan-pt.import');
        Route::delete('kontak-pimpinan-pt/{id}/delete', [\App\Http\Controllers\KontakPimpinanPTController::class, 'destroy'])->name('kontak-pimpinan-pt.destroy');
    });
});

// Route untuk me-reload captcha (Mews\Captcha)
Route::get('captcha/reload', function () {
    return response()->json(['captcha' => captcha_src('default').'?'.rand()]);
})->name('captcha.reload');
