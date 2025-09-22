<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\LaporanController;
use App\Http\Controllers\admin\MasyarakatController;
use App\Http\Controllers\admin\AdminPengaduanController;
use App\Http\Controllers\admin\PetugasController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\user\PengaduanController;
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role->name === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('home');
        }
    }
    return redirect()->route('login');
})->name('home');

Auth::routes(['middleware' => ['redirectIfAuthenticated']]);
Route::get('auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback']);


Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin-pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
    Route::get('/admin-pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('admin.pengaduan.show');
    Route::post('/admin-pengaduan/{pengaduan}/update-status', [AdminPengaduanController::class, 'updateStatus'])->name('admin.pengaduan.update-status');
    Route::post('/admin-pengaduan/{pengaduan}/reply', [AdminPengaduanController::class, 'reply'])->name('admin.pengaduan.reply');
    
    Route::get('/admin/masyarakat', [MasyarakatController::class, 'index'])->name('admin.masyarakat.index');
    Route::put('/admin/masyarakat/{masyarakat}', [MasyarakatController::class, 'update'])->name('admin.masyarakat.update');
    Route::get('/admin/petugas', [PetugasController::class, 'index'])->name('admin.petugas.index');
    Route::post('/admin/petugas', [PetugasController::class, 'store'])->name('admin.petugas.store');
    Route::put('/admin/petugas/{petugas}', [PetugasController::class, 'update'])->name('admin.petugas.update');
    Route::delete('/admin/petugas/{petugas}', [PetugasController::class, 'destroy'])->name('admin.petugas.destroy');
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/generate', [LaporanController::class, 'generate'])->name('admin.laporan.generate');
    Route::get('/admin-profile', [ProfileController::class, 'show'])->name('admin.profile.show');
    Route::put('/admin-profile', [ProfileController::class, 'update'])->name('admin.profile.update');
});

Route::middleware(['auth', 'role.user'])->group(function () {
    Route::get('/home', [UserController::class, 'index'])->name('home');

    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('user.pengaduan.index');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('user.pengaduan.store');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('user.pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/reply', [PengaduanController::class, 'reply'])->name('user.pengaduan.reply');
    Route::post('/pengaduan/{pengaduan}/rate', [PengaduanController::class, 'rate'])->name('user.pengaduan.rate');
    Route::get('/profile', [ProfileController::class, 'show'])->name('user.profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('user.profile.update');
});