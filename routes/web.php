<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResidentController as AdminResidentController;
use App\Http\Controllers\Admin\LetterTemplateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\LetterController;
use App\Http\Controllers\Admin\SettingController;

Route::get('/', fn () => redirect()->route('resident.login'));

Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

Route::prefix('penduduk')->group(function () {
    Route::get('/login', [ResidentController::class, 'showLogin'])->name('resident.login');
    Route::post('/login', [ResidentController::class, 'login'])->name('resident.login.submit');
    Route::post('/logout', [ResidentController::class, 'logout'])->name('resident.logout');

    Route::middleware('auth:resident')->group(function () {
        Route::get('/home', [ResidentController::class, 'home'])->name('resident.home');
        Route::get('/dashboard', [ResidentController::class, 'dashboard'])->name('resident.dashboard');
        Route::get('/surat', [ResidentController::class, 'letters'])->name('resident.letters');
        Route::get('/pengajuan', [ResidentController::class, 'createLetter'])->name('resident.letters.create');
        Route::post('/pengajuan', [ResidentController::class, 'storeLetter'])->name('resident.letters.store');
        Route::get('/surat/{letter}/cetak', [ResidentController::class, 'printLetter'])->name('resident.letters.print');
    });
});

Route::prefix('admin')->middleware('auth:web')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::middleware('role:Administrator')->group(function () {
        Route::resource('permissions', PermissionController::class)->except(['show']);
        Route::resource('roles', RoleController::class)->except(['show']);
    });
    Route::middleware('permission:kelola pengguna')->resource('users', UserController::class)->except(['show']);
    Route::middleware('permission:kelola penduduk')->resource('penduduk', AdminResidentController::class)->except(['show']);
    Route::middleware('permission:kelola surat')->group(function () {
        Route::resource('template-surat', LetterTemplateController::class)->except(['show']);
        Route::get('surat-masuk', [LetterController::class, 'incoming'])->name('letters.incoming');
        Route::get('surat-masuk/{letter}', [LetterController::class, 'show'])->name('letters.show');
        Route::post('surat-masuk/{letter}/status', [LetterController::class, 'updateStatus'])->name('letters.status');
        Route::get('surat-selesai', [LetterController::class, 'completed'])->name('letters.completed');
        Route::get('surat-selesai/{letter}/cetak', [LetterController::class, 'print'])->name('letters.print');
    });
    Route::middleware('permission:kelola pengaturan')->group(function () {
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
