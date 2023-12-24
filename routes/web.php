<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\web\admin\JadwalController;
use App\Http\Controllers\web\admin\KelasController as AdminKelasController;
use App\Http\Controllers\web\admin\KelasMahasiswaController;
use App\Http\Controllers\web\admin\MahasiswaController;
use App\Http\Controllers\web\admin\MataKuliahController;
use App\Http\Controllers\web\admin\PertemuanController;
use App\Http\Controllers\web\admin\UserController;
use App\Http\Controllers\web\dosen\JadwalController as DosenJadwalController;
use App\Http\Controllers\web\dosen\KelasController as DosenKelasController;
use App\Http\Controllers\web\dosen\PertemuanController as DosenPertemuanController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return to_route('login');
});

Route::controller(AuthController::class)->group(function(){
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login_attempt'])->name('login-attempt');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dosen', [AuthController::class, 'dashboard_dosen'])->name('dosen-dashboard');
    Route::get('/admin', [AuthController::class, 'dashboard_admin'])->name('admin-dashboard');
});

// Route::middleware(['user'])->group(function () {
    Route::resources([
        'admin/user'        => UserController::class,
        'admin/matakuliah'  => MataKuliahController::class,
        'admin/kelas'       => AdminKelasController::class,
        'admin/kelasmahasiswa' => KelasMahasiswaController::class,
        'admin/jadwal'      => JadwalController::class,
        'admin/kelas.pertemuan'   => PertemuanController::class,
        'admin/mahasiswa' => MahasiswaController::class,
        'dosen/dosen-kelas' => DosenKelasController::class,
        'dosen/dosen-kelas.dosen-pertemuan' => DosenPertemuanController::class,
        'dosen/dosen-jadwal' => DosenJadwalController::class
    ]);
// });
Route::get('/dosen', function(){
    $data = ['title_page' => 'Dashboard'];
    return view('web.dashboards.dashboard-dosen', $data);
})->name('dosen-dashboard');

Route::get('/admin', function(){
    $data = ['title_page' => 'Dashboard'];
    return view('web.dashboards.dashboard-admin', $data);
})->name('admin-dashboard');

Route::get('/dosen/daftar-kelas/detail-kelas/edit-pertemuan/rekam-kehadiran', function(){
    $data = ['title_page' => 'Daftar Kelas'];
    return view('web.list-kelas-pages.rekam-kehadiran', $data);
})->name('rekam-kehadiran');

Route::get('/dosen/profil', function(){
    $data = ['title_page' => 'Profil'];
    return view('web.profile-pages.profile-dosen', $data);
})->name('dosen-profil');

Route::get('/admin/profil', function(){
    $data = ['title_page' => 'Profil'];
    return view('web.profile-pages.profile-admin', $data);
})->name('admin-profil');
