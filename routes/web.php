<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengajarController;
use App\Http\Controllers\ProgramKursusController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\PengajarController as AdminPengajarController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\AdminDemoController;
use App\Http\Controllers\AdminDemoSoalController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo-kelas', [DemoController::class, 'index'])->name('demo-kelas');

Route::get('/test', function () {
    return 'TEST BERHASIL';
});
/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::resource('admin/peserta', PesertaController::class);
    Route::resource('kursus', ProgramKursusController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('admin/pengajar', AdminPengajarController::class, ['as' => 'admin']);
    Route::resource('admin/demo', AdminDemoController::class, ['as' => 'admin']);
    Route::resource('admin/demo.soal', AdminDemoSoalController::class, ['as' => 'admin']);
});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    
    // Pendaftaran
    Route::get('/pendaftaran/kursus', [UserController::class, 'daftarKursus'])->name('user.daftar-kursus');
    Route::post('/pendaftaran/kursus', [UserController::class, 'simpanPendaftaran'])->name('user.daftar-kursus.simpan');
    Route::get('/pendaftaran/status', [UserController::class, 'statusPembayaran'])->name('user.status-pembayaran');
    Route::post('/pendaftaran/bayar', [UserController::class, 'uploadPembayaran'])->name('user.upload-pembayaran');
    
});

/*
|--------------------------------------------------------------------------
| NOTIFICATIONS (ADMIN & USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web,admin'])->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifikasi/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
});

/*
|--------------------------------------------------------------------------
| PENGAJAR
|--------------------------------------------------------------------------
*/
// Pengajar Auth Routes
Route::group(['prefix' => 'pengajar', 'middleware' => ['auth:pengajar']], function () {
    Route::get('/dashboard', [PengajarController::class, 'index'])->name('pengajar.dashboard');
    Route::get('/kelas', [PengajarController::class, 'kelas'])->name('pengajar.kelas.index');
    Route::get('/kelas/{id}', [PengajarController::class, 'showKelas'])->name('pengajar.kelas.show');
});

/*
|--------------------------------------------------------------------------
| GOOGLE AUTH
|--------------------------------------------------------------------------
*/
Route::get('/auth/google/redirect', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'callback'])->name('google.callback');

require __DIR__.'/auth.php';