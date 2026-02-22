<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pengajuan',[PengajuanController::class,'form'])->name('pengajuan.form');
Route::post('/pengajuan',[PengajuanController::class,'store'])->name('pengajuan.store');
Route::get('/cek-status', [PengajuanController::class, 'cekStatus'])->name('cek.status');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class,'index'])
        ->name('admin.dashboard');

    // EXPORT EXCEL
    Route::get('/export-excel', [ExportController::class,'excel'])
        ->name('admin.export');

    Route::post('/settings', [DashboardController::class,'saveSettings'])
    ->name('admin.settings.save');

    Route::get('/print/{id}', [DashboardController::class, 'print'])
    ->name('admin.print');

    Route::get('/update-status', [DashboardController::class, 'updateStatus'])
    ->name('admin.update.status');
});