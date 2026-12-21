<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuditVerifyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DataCleanupController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\RoleLoginController;
use App\Http\Controllers\WargaModerationController;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [RoleLoginController::class, 'create'])->defaults('role', 'user')->name('login');
    Route::post('/login', [RoleLoginController::class, 'store'])->defaults('role', 'user')->name('login.attempt');

    Route::get('/petugas/login', [RoleLoginController::class, 'create'])->defaults('role', 'petugas')->name('petugas.login');
    Route::post('/petugas/login', [RoleLoginController::class, 'store'])->defaults('role', 'petugas')->name('petugas.login.attempt');

    Route::get('/admin/login', [RoleLoginController::class, 'create'])->defaults('role', 'admin')->name('admin.login');
    Route::post('/admin/login', [RoleLoginController::class, 'store'])->defaults('role', 'admin')->name('admin.login.attempt');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Cegah 405 saat /logout dibuka langsung via GET (tidak melakukan logout)
Route::get('/logout', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change.store');

    // Dashboard (otomatis sesuai role)
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/reports', fn () => redirect()->route('dashboard'));
    Route::get('/reports/{report}', fn () => redirect()->route('dashboard'));

    // Warga
    Route::middleware('role:user')->group(function () {
        Route::get('/warga/profil', function () {
            return view('dashboard.warga-profil');
        })->name('warga.profile');
        Route::put('/warga/profil', [ProfileController::class, 'updateData'])->name('warga.profile.update');
        Route::post('/warga/profil/foto', [ProfileController::class, 'updatePhoto'])->name('warga.profile.photo.update');
        Route::delete('/warga/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('warga.profile.photo.destroy');
        Route::post('/reports', [ReportController::class, 'store'])
            ->middleware('throttle:10,60')
            ->name('reports.store');
        Route::put('/reports/{report}', [ReportController::class, 'update'])
            ->middleware('throttle:15,60')
            ->name('reports.update');
        Route::delete('/reports/{report}', [ReportController::class, 'destroyByWarga'])->name('reports.destroy');
        Route::post('/reports/{report}/rate', [ReportController::class, 'rate'])->name('reports.rate');
    });

        // Admin Kelurahan
        Route::middleware('role:admin')->group(function () {
        Route::patch('/reports/{report}/verify', [ReportController::class, 'verify'])->name('reports.verify');
        Route::patch('/reports/{report}/assign', [ReportController::class, 'assignPetugas'])->name('reports.assign');


        Route::prefix('admin')->name('admin.')->group(function () {
            Route::patch('/categories/{category}/activate', [ReportController::class, 'activateCategory'])->name('categories.activate');
            Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
            Route::get('/audit-log/verify', AuditVerifyController::class)->name('audit-log.verify');
            Route::get('/laporan', [ReportController::class, 'adminReports'])->name('reports.index');
            Route::delete('/laporan/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

            // Ekspor rekap laporan (CSV / halaman cetak)
            Route::get('/laporan/export', [ReportExportController::class, 'csv'])->name('reports.export');
            Route::get('/laporan/cetak', [ReportExportController::class, 'print'])->name('reports.print');
            Route::get('/laporan/{report}/cetak', [ReportExportController::class, 'printSingle'])->name('reports.print-single');
            Route::get('/pembersihan', [DataCleanupController::class, 'index'])->name('cleanup.index');
            Route::post('/pembersihan', [DataCleanupController::class, 'run'])->name('cleanup.run');

            // Backup data
            Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
            Route::post('/backup', [BackupController::class, 'store'])->name('backup.store');
            Route::get('/backup/audit', [BackupController::class, 'exportAudit'])->name('backup.audit');
            Route::get('/backup/{file}/download', [BackupController::class, 'download'])->name('backup.download');
            Route::delete('/backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');

            // Profil admin
            Route::get('/profil', function () {
                return view('admin.profil');
            })->name('profile');
            Route::put('/profil', [ProfileController::class, 'updateData'])->name('profile.update');
            Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
            Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

            // Kelola akun petugas
            Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
            Route::get('/petugas/create', [PetugasController::class, 'create'])->name('petugas.create');
            Route::post('/petugas', [PetugasController::class, 'store'])->name('petugas.store');
            Route::get('/petugas/{petugas}/edit', [PetugasController::class, 'edit'])->name('petugas.edit');
            Route::put('/petugas/{petugas}', [PetugasController::class, 'update'])->name('petugas.update');
            Route::patch('/petugas/{petugas}/toggle', [PetugasController::class, 'toggle'])->name('petugas.toggle');

            // Moderasi akun warga
            Route::get('/warga', [WargaModerationController::class, 'index'])->name('warga.index');
            Route::patch('/warga/{user}/toggle', [WargaModerationController::class, 'toggle'])->name('warga.toggle');
        });
    });

    // Petugas Lapangan
    Route::middleware('role:petugas')->group(function () {
        Route::patch('/reports/{report}/start', [ReportController::class, 'startWork'])->name('reports.start');
        Route::patch('/reports/{report}/release', [ReportController::class, 'releaseWork'])->name('reports.release');
        Route::post('/reports/{report}/complete', [ReportController::class, 'completeWork'])->name('reports.complete');

        // Profil petugas
        Route::prefix('petugas')->name('petugas.')->group(function () {
            Route::get('/profil', function () {
                return view('petugas.profil');
            })->name('profile');
            Route::put('/profil', [ProfileController::class, 'updateData'])->name('profile.update');
            Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
            Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
        });
    });
});

Route::get('/media/{path}', function (string $path) {
    $disk = Storage::disk(config('filesystems.default', 's3'));
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*');
