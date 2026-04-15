<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaPengaduanController;
use App\Http\Controllers\AdminPengaduanController;

/*
|--------------------------------------------------------------------------
| REDIRECT AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTH (HANYA UNTUK YANG BELUM LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

});


/*
|--------------------------------------------------------------------------
| LOGOUT (HARUS SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('loginManual')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});


/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:siswa'])->group(function () {

    // DASHBOARD SISWA
    Route::get('/siswa/dashboard', [SiswaPengaduanController::class, 'dashboard'])
        ->name('siswa.dashboard');

    // PENGADUAN SISWA
    Route::get('/siswa/pengaduan', [SiswaPengaduanController::class, 'index'])
        ->name('siswa.pengaduan.index');

    Route::get('/siswa/pengaduan/create', [SiswaPengaduanController::class, 'create'])
        ->name('siswa.pengaduan.create');

    Route::post('/siswa/pengaduan', [SiswaPengaduanController::class, 'store'])
        ->name('siswa.pengaduan.store');

    Route::get('/siswa/pengaduan/{id}', [SiswaPengaduanController::class, 'show'])
        ->name('siswa.pengaduan.show');

    Route::delete('/siswa/pengaduan/{id}', [SiswaPengaduanController::class, 'destroy'])
        ->name('siswa.pengaduan.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:admin'])->group(function () {

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', [AdminPengaduanController::class, 'dashboard'])
        ->name('admin.dashboard');

    // PENGADUAN ADMIN
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])
        ->name('admin.pengaduan.index');

    Route::get('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'show'])
        ->name('admin.pengaduan.show');

    Route::get('/admin/pengaduan/{id}/edit', [AdminPengaduanController::class, 'edit'])
        ->name('admin.pengaduan.edit');

    Route::put('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'update'])
        ->name('admin.pengaduan.update');

    Route::delete('/admin/pengaduan/{id}', [AdminPengaduanController::class, 'destroy'])
        ->name('admin.pengaduan.destroy');
});