<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UsersController;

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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('profile/{id}', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('change-password', [ChangePasswordController::class, 'index'])->name('change-password.index');
    Route::put('change-password/{id}', [ChangePasswordController::class, 'update'])->name('change-password.update');

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('role:SUPERADMIN')->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::resource('settings', SettingsController::class);

        Route::get('dashboard/users', [UsersController::class, 'index'])->name('dashboard.users.index');
    });
});
