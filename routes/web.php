<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\KategoriTamuController;
use App\Http\Controllers\KlasifikasiLayananController;
use App\Http\Controllers\LayananULTController;
use App\Http\Controllers\LoketController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\PengajuanAudiensiController;
use App\Http\Controllers\PengusulController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TandaTerimaController;
use App\Http\Controllers\TimKerjaController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

//  Route yang dapat diakses jika user belum login
Route::get('/', function () {
    $user = auth()->user();
    // Jika user memiliki role
    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->roles && $user->roleid) {
        switch ($user->roleid) {
            case 1: // SUPERADMIN
            case 2: // Sekretaris
            case 3: // Operator pengaduan
            case 4: // Operator ULT
            case 5: // KABAG
            case 7: // Admin Pengaduan dan ULT
                return redirect()->route('dashboard.index');
            default:
                return redirect()->route('pengusul.index');
        }
    }
})->name('index');

Route::get('jadwal-kegiatan-tampil', [\App\Http\Controllers\JadwalKegiatanController::class, 'tampil'])->name('jadwal-kegiatan.tampil');
Route::get('layanan-ult/qrcode/{id}/show', [LayananULTController::class, 'showQRCode'])->name('layanan-ult.qrcode.show');
Route::get('tanda-terima/{id}/download', [TandaTerimaController::class, 'show'])->name('tanda-terima.download');

// Print Antrian
Route::get('antrian/print', [\App\Http\Controllers\PrintAntrianController::class, 'index'])->name('antrian.print.index');
Route::match(['GET', 'POST'], 'antrian/print/struk', [\App\Http\Controllers\PrintAntrianController::class, 'printStruk'])->name('antrian.print.struk');

// Ruang Tunggu
Route::get('antrian/ruang-tunggu', [\App\Http\Controllers\RuangTungguController::class, 'index'])->name('antrian.ruang-tunggu.index');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('login.authenticate');

    Route::get('register', [RegisterController::class, 'index'])->name('register.index');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');

    // Email Verification Routes (accessible without login)
    Route::get('/email/verify', [\App\Http\Controllers\CustomEmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\CustomEmailVerificationController::class, 'verify'])->name('verification.verify');
    Route::post('/email/verification-notification', [\App\Http\Controllers\CustomEmailVerificationController::class, 'resend'])->name('verification.send');

    Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot-password.index');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('forgot-password.email');
    Route::get('forgot-password/reset/{token}', [ForgotPasswordController::class, 'show'])->name('password.reset');
    Route::put('forgot-password/reset', [ForgotPasswordController::class, 'update'])->name('forgot-password.update');
});

//  Route yang dapat diakses jika user sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');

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

    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('change-password', [ChangePasswordController::class, 'index'])->name('change-password.index');
    Route::put('change-password/{id}', [ChangePasswordController::class, 'update'])->name('change-password.update');

    Route::get('panduan', [PanduanController::class, 'index'])->name('panduan.index');
    Route::get('panduan/{id}/show', [PanduanController::class, 'show'])->name('panduan.detail');

    Route::middleware('role:1')->group(function () {
        Route::get('backup', [App\Http\Controllers\BackupController::class, 'index'])->name('backup.index');
        Route::post('backup/create', [App\Http\Controllers\BackupController::class, 'create'])->name('backup.create');
        Route::get('backup/download/{filename}', [App\Http\Controllers\BackupController::class, 'download'])->name('backup.download');
        Route::get('backup/extract/{filename}', [App\Http\Controllers\BackupController::class, 'extract'])->name('backup.extract');
        Route::delete('backup/{filename}', [App\Http\Controllers\BackupController::class, 'destroy'])->name('backup.destroy');
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Gunakan middleware permission untuk group
    Route::middleware(['permissions:manage-settings', 'role:1'])->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings/{id}/update', [SettingsController::class, 'update'])->name('settings.update');
    });

    Route::middleware('permissions:view-permissions')->group(function () {
        Route::get('permissions', [PermissionsController::class, 'index'])->name('permissions.index');
    });

    Route::middleware('permissions:manage-roles')->group(function () {
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles/store', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{id}/update', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{id}/delete', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    Route::middleware('permissions:manage-users')->group(function () {
        Route::get('users', [UsersController::class, 'index'])->name('users.index');
        Route::get('users/pengusul', [UsersController::class, 'pengusul'])->name('users.pengusul');

        Route::get('users/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('users/store', [UsersController::class, 'store'])->name('users.store');

        Route::get('users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{id}/update', [UsersController::class, 'update'])->name('users.update');
        Route::put('users/{id}/update-status', [UsersController::class, 'update_status'])->name('users.update_status');

        Route::get('users/{id}/show', [UsersController::class, 'show'])->name('users.detail');
        Route::delete('users/{id}/delete', [UsersController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware(['permissions:manage-panduan', 'role:1'])->group(function () {
        Route::get('panduan/create', [PanduanController::class, 'create'])->name('panduan.create');
        Route::post('panduan/store', [PanduanController::class, 'store'])->name('panduan.store');

        Route::get('panduan/{id}/edit', [PanduanController::class, 'edit'])->name('panduan.edit');
        Route::put('panduan/{id}/update', [PanduanController::class, 'update'])->name('panduan.update');

        Route::delete('panduan/{id}/delete', [PanduanController::class, 'destroy'])->name('panduan.destroy');

        Route::post('panduan/import', [PanduanController::class, 'import'])->name('panduan.import');
        Route::get('panduan/export', [PanduanController::class, 'export'])->name('panduan.export');
    });

    Route::middleware('permissions:manage-jadwal-kegiatan')->group(function () {
        Route::get('jadwal-kegiatan', [\App\Http\Controllers\JadwalKegiatanController::class, 'index'])->name('jadwal-kegiatan.index');
        Route::get('jadwal-kegiatan/data', [\App\Http\Controllers\JadwalKegiatanController::class, 'showAll'])->name('jadwal-kegiatan.data');

        Route::get('jadwal-kegiatan/create', [\App\Http\Controllers\JadwalKegiatanController::class, 'create'])->name('jadwal-kegiatan.create');
        Route::post('jadwal-kegiatan/store', [\App\Http\Controllers\JadwalKegiatanController::class, 'store'])->name('jadwal-kegiatan.store');

        Route::get('jadwal-kegiatan/{id}/edit', [\App\Http\Controllers\JadwalKegiatanController::class, 'edit'])->name('jadwal-kegiatan.edit');
        Route::put('jadwal-kegiatan/{id}/update', [\App\Http\Controllers\JadwalKegiatanController::class, 'update'])->name('jadwal-kegiatan.update');

        Route::delete('jadwal-kegiatan/{id}/delete', [\App\Http\Controllers\JadwalKegiatanController::class, 'destroy'])->name('jadwal-kegiatan.destroy');
    });

    Route::middleware('permissions:manage-penanggung-jawab-kegiatan')->group(function () {
        Route::get('penanggung-jawab-kegiatan', [\App\Http\Controllers\PJKegiatanController::class, 'index'])->name('penanggung-jawab-kegiatan.index');

        Route::get('penanggung-jawab-kegiatan/create', [\App\Http\Controllers\PJKegiatanController::class, 'create'])->name('penanggung-jawab-kegiatan.create');
        Route::post('penanggung-jawab-kegiatan/store', [\App\Http\Controllers\PJKegiatanController::class, 'store'])->name('penanggung-jawab-kegiatan.store');

        Route::get('penanggung-jawab-kegiatan/{id}/edit', [\App\Http\Controllers\PJKegiatanController::class, 'edit'])->name('penanggung-jawab-kegiatan.edit');
        Route::put('penanggung-jawab-kegiatan/{id}/update', [\App\Http\Controllers\PJKegiatanController::class, 'update'])->name('penanggung-jawab-kegiatan.update');

        Route::delete('penanggung-jawab-kegiatan/{id}/delete', [\App\Http\Controllers\PJKegiatanController::class, 'destroy'])->name('penanggung-jawab-kegiatan.destroy');
    });

    Route::middleware('permissions:manage-pengajuan')->group(function () {
        Route::get('pengajuan', [\App\Http\Controllers\PengajuanAudiensiController::class, 'index'])->name('pengajuan.index');
        // Route::get('pengajuan/rekapitulasi', [\App\Http\Controllers\PengajuanAudiensiController::class, 'rekapPengajuan'])->name('pengajuan.rekapitulasi');
        Route::get('pengajuan/{id}/show', [\App\Http\Controllers\PengajuanAudiensiController::class, 'showPengajuan'])->name('pengajuan.show');

        Route::get('pengajuan/{id}/edit', [\App\Http\Controllers\PengajuanAudiensiController::class, 'edit'])->name('pengajuan.edit');
        Route::put('pengajuan/{id}/update', [\App\Http\Controllers\PengajuanAudiensiController::class, 'update'])->name('pengajuan.update');

        Route::post('pengajuan/import', [\App\Http\Controllers\PengajuanAudiensiController::class, 'import'])->name('pengajuan.import');
        Route::get('pengajuan/export', [\App\Http\Controllers\PengajuanAudiensiController::class, 'export'])->name('pengajuan.export');
    });

    Route::middleware('permissions:manage-kategori-tamu')->group(function () {
        Route::get('kategori-tamu', [KategoriTamuController::class, 'index'])->name('kategori-tamu.index');

        Route::get('kategori-tamu/create', [KategoriTamuController::class, 'create'])->name('kategori-tamu.create');
        Route::post('kategori-tamu/store', [KategoriTamuController::class, 'store'])->name('kategori-tamu.store');

        Route::get('kategori-tamu/{id}/edit', [KategoriTamuController::class, 'edit'])->name('kategori-tamu.edit');
        Route::put('kategori-tamu/{id}/update', [KategoriTamuController::class, 'update'])->name('kategori-tamu.update');

        Route::delete('kategori-tamu/{id}/delete', [KategoriTamuController::class, 'destroy'])->name('kategori-tamu.destroy');

        Route::post('kategori-tamu/import', [KategoriTamuController::class, 'import'])->name('kategori-tamu.import');
        Route::get('kategori-tamu/export', [KategoriTamuController::class, 'export'])->name('kategori-tamu.export');
    });

    Route::middleware('permissions:manage-platform-pengaduan')->group(function () {
        Route::get('platform-pengaduan', [\App\Http\Controllers\PlatformPengaduanController::class, 'index'])->name('platform-pengaduan.index');

        Route::get('platform-pengaduan/create', [\App\Http\Controllers\PlatformPengaduanController::class, 'create'])->name('platform-pengaduan.create');
        Route::post('platform-pengaduan/store', [\App\Http\Controllers\PlatformPengaduanController::class, 'store'])->name('platform-pengaduan.store');

        Route::get('platform-pengaduan/{id}/edit', [\App\Http\Controllers\PlatformPengaduanController::class, 'edit'])->name('platform-pengaduan.edit');
        Route::put('platform-pengaduan/{id}/update', [\App\Http\Controllers\PlatformPengaduanController::class, 'update'])->name('platform-pengaduan.update');

        Route::delete('platform-pengaduan/{id}/delete', [\App\Http\Controllers\PlatformPengaduanController::class, 'destroy'])->name('platform-pengaduan.destroy');

        Route::post('platform-pengaduan/import', [\App\Http\Controllers\PlatformPengaduanController::class, 'import'])->name('platform-pengaduan.import');
        Route::get('platform-pengaduan/export', [\App\Http\Controllers\PlatformPengaduanController::class, 'export'])->name('platform-pengaduan.export');
    });

    Route::middleware('permissions:manage-klasifikasi-layanan')->group(function () {
        Route::get('klasifikasi-layanan', [KlasifikasiLayananController::class, 'index'])->name('klasifikasi-layanan.index');

        Route::get('klasifikasi-layanan/create', [KlasifikasiLayananController::class, 'create'])->name('klasifikasi-layanan.create');
        Route::post('klasifikasi-layanan/store', [KlasifikasiLayananController::class, 'store'])->name('klasifikasi-layanan.store');

        Route::get('klasifikasi-layanan/{id}/edit', [KlasifikasiLayananController::class, 'edit'])->name('klasifikasi-layanan.edit');
        Route::put('klasifikasi-layanan/{id}/update', [KlasifikasiLayananController::class, 'update'])->name('klasifikasi-layanan.update');

        Route::delete('klasifikasi-layanan/{id}/delete', [KlasifikasiLayananController::class, 'destroy'])->name('klasifikasi-layanan.destroy');
    });

    Route::middleware('permissions:manage-jenis-layanan')->group(function () {
        Route::get('jenis-layanan', [\App\Http\Controllers\JenisLayananController::class, 'index'])->name('jenis-layanan.index');

        Route::get('jenis-layanan/create', [\App\Http\Controllers\JenisLayananController::class, 'create'])->name('jenis-layanan.create');
        Route::post('jenis-layanan/store', [\App\Http\Controllers\JenisLayananController::class, 'store'])->name('jenis-layanan.store');

        Route::get('jenis-layanan/{id}/edit', [\App\Http\Controllers\JenisLayananController::class, 'edit'])->name('jenis-layanan.edit');
        Route::put('jenis-layanan/{id}/update', [\App\Http\Controllers\JenisLayananController::class, 'update'])->name('jenis-layanan.update');

        Route::delete('jenis-layanan/{id}/delete', [\App\Http\Controllers\JenisLayananController::class, 'destroy'])->name('jenis-layanan.destroy');
    });

    Route::middleware('permissions:manage-status-tindaklanjut')->group(function () {
        Route::get('status-tindaklanjut', [\App\Http\Controllers\StatusTindakLanjutController::class, 'index'])->name('status-tindaklanjut.index');

        Route::get('status-tindaklanjut/create', [\App\Http\Controllers\StatusTindakLanjutController::class, 'create'])->name('status-tindaklanjut.create');
        Route::post('status-tindaklanjut/store', [\App\Http\Controllers\StatusTindakLanjutController::class, 'store'])->name('status-tindaklanjut.store');

        Route::get('status-tindaklanjut/{id}/edit', [\App\Http\Controllers\StatusTindakLanjutController::class, 'edit'])->name('status-tindaklanjut.edit');
        Route::put('status-tindaklanjut/{id}/update', [\App\Http\Controllers\StatusTindakLanjutController::class, 'update'])->name('status-tindaklanjut.update');

        Route::delete('status-tindaklanjut/{id}/delete', [\App\Http\Controllers\StatusTindakLanjutController::class, 'destroy'])->name('status-tindaklanjut.destroy');

        Route::post('status-tindaklanjut/import', [\App\Http\Controllers\StatusTindakLanjutController::class, 'import'])->name('status-tindaklanjut.import');
        Route::get('status-tindaklanjut/export', [\App\Http\Controllers\StatusTindakLanjutController::class, 'export'])->name('status-tindaklanjut.export');
    });

    Route::middleware('permissions:manage-status-pengaduan')->group(function () {
        Route::get('status-pengaduan', [\App\Http\Controllers\StatusPengaduanController::class, 'index'])->name('status-pengaduan.index');

        Route::get('status-pengaduan/create', [\App\Http\Controllers\StatusPengaduanController::class, 'create'])->name('status-pengaduan.create');
        Route::post('status-pengaduan/store', [\App\Http\Controllers\StatusPengaduanController::class, 'store'])->name('status-pengaduan.store');

        Route::get('status-pengaduan/{id}/edit', [\App\Http\Controllers\StatusPengaduanController::class, 'edit'])->name('status-pengaduan.edit');
        Route::put('status-pengaduan/{id}/update', [\App\Http\Controllers\StatusPengaduanController::class, 'update'])->name('status-pengaduan.update');

        Route::delete('status-pengaduan/{id}/delete', [\App\Http\Controllers\StatusPengaduanController::class, 'destroy'])->name('status-pengaduan.destroy');

        Route::post('status-pengaduan/import', [\App\Http\Controllers\StatusPengaduanController::class, 'import'])->name('status-pengaduan.import');
        Route::get('status-pengaduan/export', [\App\Http\Controllers\StatusPengaduanController::class, 'export'])->name('status-pengaduan.export');
    });

    Route::middleware('permissions:manage-tim-kerja')->group(function () {
        Route::get('tim-kerja', [TimKerjaController::class, 'index'])->name('tim-kerja.index');

        Route::get('tim-kerja/create', [TimKerjaController::class, 'create'])->name('tim-kerja.create');
        Route::post('tim-kerja/store', [TimKerjaController::class, 'store'])->name('tim-kerja.store');

        Route::get('tim-kerja/{id}/edit', [TimKerjaController::class, 'edit'])->name('tim-kerja.edit');
        Route::put('tim-kerja/{id}/update', [TimKerjaController::class, 'update'])->name('tim-kerja.update');

        Route::delete('tim-kerja/{id}/delete', [TimKerjaController::class, 'destroy'])->name('tim-kerja.destroy');

        Route::post('tim-kerja/import', [TimKerjaController::class, 'import'])->name('tim-kerja.import');
        Route::get('tim-kerja/export', [TimKerjaController::class, 'export'])->name('tim-kerja.export');
    });

    Route::middleware('permissions:manage-pengaduan')->group(function () {
        Route::get('pengaduan', [\App\Http\Controllers\PengaduanController::class, 'index'])->name('pengaduan.index');

        Route::get('pengaduan/create', [\App\Http\Controllers\PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('pengaduan/store', [\App\Http\Controllers\PengaduanController::class, 'store'])->name('pengaduan.store');

        Route::get('pengaduan/{id}/edit', [\App\Http\Controllers\PengaduanController::class, 'edit'])->name('pengaduan.edit');
        Route::put('pengaduan/{id}/update', [\App\Http\Controllers\PengaduanController::class, 'update'])->name('pengaduan.update');

        Route::get('pengaduan/{id}/show', [\App\Http\Controllers\PengaduanController::class, 'show'])->name('pengaduan.detail');
        Route::delete('pengaduan/{id}/delete', [\App\Http\Controllers\PengaduanController::class, 'destroy'])->name('pengaduan.destroy');

        Route::post('pengaduan/import', [\App\Http\Controllers\PengaduanController::class, 'import'])->name('pengaduan.import');
        Route::get('pengaduan/export', [\App\Http\Controllers\PengaduanController::class, 'export'])->name('pengaduan.export');
    });

    Route::middleware('permissions:manage-ult')->group(function () {
        Route::get('ult', [\App\Http\Controllers\LayananULTController::class, 'index'])->name('ult.index');

        Route::get('ult/create', [\App\Http\Controllers\LayananULTController::class, 'create'])->name('ult.create');
        Route::post('ult/store', [\App\Http\Controllers\LayananULTController::class, 'store'])->name('ult.store');

        Route::get('ult/{id}/edit', [\App\Http\Controllers\LayananULTController::class, 'edit'])->name('ult.edit');
        Route::put('ult/{id}/update', [\App\Http\Controllers\LayananULTController::class, 'update'])->name('ult.update');

        Route::get('ult/{id}/show', [\App\Http\Controllers\LayananULTController::class, 'show'])->name('ult.detail');
        Route::delete('ult/{id}/delete', [\App\Http\Controllers\LayananULTController::class, 'destroy'])->name('ult.destroy');

        // Route untuk menghapus bukti tindak lanjut individual
        Route::delete('ult/bukti-tindaklanjut/{id}', [\App\Http\Controllers\LayananULTController::class, 'deleteBuktiTindakLanjut'])->name('ult.deleteBuktiTindakLanjut');

        Route::post('ult/import', [\App\Http\Controllers\LayananULTController::class, 'import'])->name('ult.import');
        Route::get('ult/export', [\App\Http\Controllers\LayananULTController::class, 'export'])->name('ult.export');
    });

    Route::middleware('permissions:manage-antrian')->group(function () {
        // Antrian
        Route::get('antrian', [AntrianController::class, 'index'])->name('antrian.index');
        Route::get('antrian/status/{id}', [\App\Http\Controllers\AntrianController::class, 'status'])->name('antrian.status');
        Route::delete('antrian/{id}/delete', [AntrianController::class, 'destroy'])->name('antrian.destroy');

        // Loket
        Route::get('antrian/loket', [LoketController::class, 'index'])->name('antrian.loket.index');
        Route::get('antrian/loket/create', [LoketController::class, 'create'])->name('antrian.loket.create');
        Route::post('antrian/loket/store', [LoketController::class, 'store'])->name('antrian.loket.store');
        Route::get('antrian/loket/{id}/edit', [LoketController::class, 'edit'])->name('antrian.loket.edit');
        Route::put('antrian/loket/{id}/update', [LoketController::class, 'update'])->name('antrian.loket.update');
        Route::get('antrian/loket/called/{id}', [LoketController::class, 'called'])->name('antrian.loket.called');
        Route::get('antrian/loket/served/{id}', [LoketController::class, 'served'])->name('antrian.loket.served');
        Route::get('antrian/loket/finished/{id}', [LoketController::class, 'finish'])->name('antrian.loket.finished');
        Route::delete('antrian/loket/{id}/delete', [LoketController::class, 'destroy'])->name('antrian.loket.destroy');

        // Services
        Route::get('antrian/services', [ServicesController::class, 'index'])->name('antrian.services.index');
        Route::get('antrian/services/create', [ServicesController::class, 'create'])->name('antrian.services.create');
        Route::post('antrian/services/store', [ServicesController::class, 'store'])->name('antrian.services.store');
        Route::get('antrian/services/{id}/edit', [ServicesController::class, 'edit'])->name('antrian.services.edit');
        Route::put('antrian/services/{id}/update', [ServicesController::class, 'update'])->name('antrian.services.update');
        Route::delete('antrian/services/{id}/delete', [ServicesController::class, 'destroy'])->name('antrian.services.destroy');
    });

    Route::middleware('permissions:sekretaris-pimpinan')->group(function () {
        // Route::get('sekretaris', [SekretarisController::class, 'index'])->name('sekretaris.index');
        // Route::get('sekretaris/pengajuan/{id}', [PengajuanAudiensiController::class, 'showPengajuan'])->name('pengajuan.show');
        // Route::put('sekretaris/pengajuan/{id}/cancel', [\App\Http\Controllers\PengajuanAudiensiController::class, 'pembatalan'])->name('pengajuan.cancel');

        Route::get('sekretaris/rekapitulasi-audiensi', [\App\Http\Controllers\SekretarisController::class, 'rekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi');
        Route::get('sekretaris/rekapitulasi-audiensi/create', [\App\Http\Controllers\SekretarisController::class, 'createRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.create');
        Route::post('sekretaris/rekapitulasi-audiensi/store', [\App\Http\Controllers\SekretarisController::class, 'storeRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.store');
        Route::get('sekretaris/rekapitulasi-audiensi/{id}/show', [\App\Http\Controllers\SekretarisController::class, 'showRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.show');
        Route::get('sekretaris/rekapitulasi-audiensi/{id}/edit', [\App\Http\Controllers\SekretarisController::class, 'editRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.edit');
        Route::put('sekretaris/rekapitulasi-audiensi/{id}/update', [\App\Http\Controllers\SekretarisController::class, 'updateRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.update');
        Route::delete('sekretaris/rekapitulasi-audiensi/{id}/delete', [\App\Http\Controllers\SekretarisController::class, 'destroyRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.destroy');
        Route::post('sekretaris/rekapitulasi-audiensi/import', [\App\Http\Controllers\SekretarisController::class, 'importRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.import');
        Route::get('sekretaris/rekapitulasi-audiensi/export', [\App\Http\Controllers\SekretarisController::class, 'exportRekapAudiensi'])->name('sekretaris.rekapitulasi-audiensi.export');
    });

    Route::middleware('permissions:pengusul')->group(function () {
        Route::get('pengusul', [PengusulController::class, 'index'])->name('pengusul.index');

        Route::get('pengusul/pengajuan/create', [PengusulController::class, 'create'])->name('pengusul.pengajuan.create');
        Route::post('pengusul/pengajuan/store', [PengusulController::class, 'store'])->name('pengusul.pengajuan.store');

        Route::get('pengusul/pengajuan/{id}/edit', [PengusulController::class, 'edit'])->name('pengusul.pengajuan.edit');
        Route::put('pengusul/pengajuan/{id}/update', [PengusulController::class, 'update'])->name('pengusul.pengajuan.update');

        Route::get('pengusul/pengajuan/draft', [PengusulController::class, 'draft'])->name('pengusul.pengajuan.draft');
        Route::get('pengusul/pengajuan/{id}/ajukan', [PengusulController::class, 'ajukan'])->name('pengusul.pengajuan.ajukan');

        Route::get('pengusul/history', [PengusulController::class, 'history'])->name('pengusul.history.index');
        Route::get('pengusul/history/{id}', [PengusulController::class, 'show'])->name('pengusul.history.show');

        Route::delete('pengusul/pengajuan/{id}/delete', [PengusulController::class, 'destroy'])->name('pengusul.pengajuan.destroy');
    });

    Route::middleware('permissions:manage-buku-register-pelayanan-informasi-publik')->group(function () {
        Route::get('buku-register-pelayanan-informasi-publik', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'index'])->name('buku-register-pelayanan-informasi-publik.index');

        Route::get('buku-register-pelayanan-informasi-publik/create', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'create'])->name('buku-register-pelayanan-informasi-publik.create');
        Route::post('buku-register-pelayanan-informasi-publik/store', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'store'])->name('buku-register-pelayanan-informasi-publik.store');

        Route::get('buku-register-pelayanan-informasi-publik/{id}/edit', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'edit'])->name('buku-register-pelayanan-informasi-publik.edit');
        Route::put('buku-register-pelayanan-informasi-publik/{id}/update', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'update'])->name('buku-register-pelayanan-informasi-publik.update');

        Route::get('buku-register-pelayanan-informasi-publik/{id}/show', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'show'])->name('buku-register-pelayanan-informasi-publik.show');
        Route::delete('buku-register-pelayanan-informasi-publik/{id}/delete', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'destroy'])->name('buku-register-pelayanan-informasi-publik.destroy');

        Route::post('buku-register-pelayanan-informasi-publik/import', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'import'])->name('buku-register-pelayanan-informasi-publik.import');
        Route::get('buku-register-pelayanan-informasi-publik/export', [\App\Http\Controllers\BukuRegisterPelayananInformasiPublikController::class, 'export'])->name('buku-register-pelayanan-informasi-publik.export');
    });
});

Route::get('captcha/reload', function () {
    return response()->json(['captcha' => captcha_src('default').'?'.rand()]);
})->name('captcha.reload');
