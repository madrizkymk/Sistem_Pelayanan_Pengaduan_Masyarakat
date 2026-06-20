<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Bidang\DashboardController as BidangDashboardController;
use App\Http\Controllers\Bidang\PengaduanController as BidangPengaduanController;
use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Ketua\LaporanController as KetuaLaporanController;
use App\Http\Controllers\Ketua\PengaduanController as KetuaPengaduanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'totalPengaduan' => Pengaduan::count(),
        'totalSelesai' => Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count(),
        'totalDiproses' => Pengaduan::where('status', Pengaduan::STATUS_DIPROSES)->count(),
        'totalDitolak' => Pengaduan::where('status', Pengaduan::STATUS_DITOLAK)->count(),
    ]);
});

Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/cek-status', [PengaduanController::class, 'cekForm'])->name('pengaduan.cek.form');
Route::post('/cek-status', [PengaduanController::class, 'cekStatus'])->name('pengaduan.cek.status');

Route::get('/dashboard', function () {
    $user = request()->user();

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'bidang' => redirect()->route('bidang.dashboard'),
        'ketua' => redirect()->route('ketua.dashboard'),
        default => redirect('/'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [AdminPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/verify', [AdminPengaduanController::class, 'verify'])->name('pengaduan.verify');
    Route::post('/pengaduan/{pengaduan}/reject', [AdminPengaduanController::class, 'reject'])->name('pengaduan.reject');
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [AdminLaporanController::class, 'pdf'])->name('laporan.pdf');
});

Route::prefix('bidang')->middleware(['auth', 'role:bidang'])->name('bidang.')->group(function () {
    Route::get('/dashboard', [BidangDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan', [BidangPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [BidangPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/tindak-lanjut', [BidangPengaduanController::class, 'storeTindakLanjut'])->name('pengaduan.tindak-lanjut');
});

Route::prefix('ketua')->middleware(['auth', 'role:ketua'])->name('ketua.')->group(function () {
    Route::get('/dashboard', [KetuaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan', [KetuaPengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [KetuaPengaduanController::class, 'show'])->name('pengaduan.show');
    Route::get('/laporan', [KetuaLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [KetuaLaporanController::class, 'pdf'])->name('laporan.pdf');
});

require __DIR__.'/auth.php';
