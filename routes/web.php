<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\SekretarisController;
use App\Http\Controllers\PengajuanAudiensiController;
use App\Http\Controllers\MeetController;

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

//  Route yang dapat diakses jika user belum login
Route::get('/', function () {
    return view('welcome');
})->name('index');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('login.authenticate');
    
    Route::get('register', [RegisterController::class, 'index'])->name('register.index');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot-password.index');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('forgot-password/reset/{token}', [ForgotPasswordController::class, 'show'])->name('password.reset');
    Route::put('forgot-password/reset', [ForgotPasswordController::class, 'update'])->name('password.update');
});

//  Route yang dapat diakses jika user sudah login
Route::middleware('auth')->group(function () {
    // Route yang hanya bisa diakses oleh user yang sudah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('change-password', [ChangePasswordController::class, 'index'])->name('change-password.index');
    Route::put('change-password/{id}', [ChangePasswordController::class, 'update'])->name('change-password.update');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Gunakan middleware permission untuk group
    Route::middleware('permission:manage-settings')->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings/{id}/update', [SettingsController::class, 'update'])->name('settings.update');
    });

    Route::middleware('permission:view-permissions')->group(function () {
        Route::get('permissions', [PermissionsController::class, 'index'])->name('permissions.index');
    });

    Route::middleware('permission:manage-roles')->group(function () {
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('roles/store', [RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{id}/update', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{id}/delete', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    Route::middleware('permission:manage-users')->group(function () {
        Route::get('users', [UsersController::class, 'index'])->name('users.index');
        Route::get('users/create', [UsersController::class, 'create'])->name('users.create');
        Route::post('users/store', [UsersController::class, 'store'])->name('users.store');
        Route::get('users/{id}/edit', [UsersController::class, 'edit'])->name('users.edit');
        Route::put('users/{id}/update', [UsersController::class, 'update'])->name('users.update');
        Route::put('users/{id}/update', [UsersController::class, 'update_status'])->name('users.update_status');
        Route::delete('users/{id}/delete', [UsersController::class, 'destroy'])->name('users.destroy');
    });

    Route::middleware('permission:operator')->group(function () {
        Route::get('operator', function () {
            return view('operator.index');
        })->name('operator.index');
    });

    Route::middleware('permission:sekretaris-pimpinan')->group(function () {
        Route::get('sekretaris', [SekretarisController::class, 'index'])->name('sekretaris.index');
        Route::get('sekretaris/pengajuan', [SekretarisController::class, 'showAll'])->name('sekretaris.pengajuan.index');
        Route::get('sekretaris/pengajuan/{id}/detail', [SekretarisController::class, 'show'])->name('sekretaris.pengajuan.detail');
        Route::get('sekretaris/pengajuan/{id}/edit', [SekretarisController::class, 'edit'])->name('sekretaris.pengajuan.edit');
        Route::put('sekretaris/pengajuan/{id}/update', [SekretarisController::class, 'update'])->name('sekretaris.pengajuan.update');
        
        Route::get('sekretaris/pengajuan/export', [SekretarisController::class, 'export'])->name('sekretaris.pengajuan.export');
        Route::post('/pengajuan/import', [SekretarisController::class, 'import'])->name('sekretaris.pengajuan.import');
    });

    Route::middleware('permission:pengusul')->group(function () {
        Route::get('pengusul', [PengajuanAudiensiController::class, 'index'])->name('pengusul.index');
        Route::get('pengusul/pengajuan', [PengajuanAudiensiController::class, 'create'])->name('pengusul.pengajuan.create');
        Route::post('pengusul/pengajuan/store', [PengajuanAudiensiController::class, 'store'])->name('pengusul.pengajuan.store');
        Route::get('pengusul/history', [PengajuanAudiensiController::class, 'history'])->name('pengusul.history.index');
    });

    // Untuk mengizinkan akses jika user memiliki salah satu dari permission 'sekretaris-pimpinan' atau 'pengusul',
    // pastikan middleware permission mendukung multiple permission (biasanya dari spatie/laravel-permission).
    Route::middleware('multi_permission:sekretaris-pimpinan,pengusul')->group(function () {
        Route::get('/meet/{id}', [MeetController::class, 'show'])->name('meet.index');
    });
});
