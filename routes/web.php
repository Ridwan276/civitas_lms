<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\NilaiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/profile', function () {
    return view('profile', ['user' => Auth::user()->fresh()]);
})->middleware('auth')->name('profile');

Route::get('/jadwal', [App\Http\Controllers\DashboardController::class, 'jadwal'])->name('jadwal');

Route::view('/nilai', 'nilai')->name('nilai');
Route::get('/pengumuman', [DashboardController::class, 'pengumuman'])->name('pengumuman');
Route::view('/perpustakaan', 'perpustakaan')->name('perpustakaan');
Route::get('/bantuan', [DashboardController::class, 'bantuan'])->name('bantuan');
Route::view('/panduan', 'panduan')->name('panduan');
Route::view('/faq', 'faq')->name('faq');

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::resource('materials', MaterialController::class)->only(['index', 'create', 'store']);
    Route::get('materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
    Route::get('/mahasiswa/tugas', [TugasController::class, 'mahasiswaIndex'])->name('mahasiswa.tugas.index');
    Route::get('/mahasiswa/tugas/{tuga}/download', [TugasController::class, 'mahasiswaDownload'])->name('mahasiswa.tugas.download');
    Route::post('/mahasiswa/tugas/{tuga}/upload', [TugasController::class, 'uploadJawaban'])->name('mahasiswa.tugas.upload');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('kelas', [KelasController::class, 'indexAdmin'])->name('kelas.index');
    Route::resource('kelas', KelasController::class)->except(['index']);
    Route::resource('users', UserController::class);
    Route::resource('materials', MaterialController::class);
    Route::resource('tugas', TugasController::class);
});

require __DIR__.'/auth.php';

// Route custom login harus di bawah agar menimpa route default
Route::get('/login', function (\Illuminate\Http\Request $request) {
    $role = $request->query('role');
    return view('auth.select-role', compact('role'));
})->name('login');

// Setelah memilih role, redirect ke form login dengan role sebagai parameter
Route::get('/login/{role}', function ($role) {
    session(['login_role' => $role]);
    return redirect()->route('login.form', ['role' => $role]);
})->name('login.role');

// Tampilkan form login email & password sesuai role
Route::get('/login-form/{role}', function ($role) {
    return view('auth.login', compact('role'));
})->name('login.form');

// Redirect otomatis setelah login
Route::get('/redirect-dashboard', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'dosen') {
        return redirect()->route('dosen.dashboard');
    } else {
        return redirect()->route('mahasiswa.dashboard');
    }
})->middleware('auth')->name('redirect.dashboard');

// Dashboard admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    // Fitur admin lain ...
});
// Dashboard dosen
Route::middleware(['auth', 'role:dosen'])->group(function () {
    Route::get('/dosen/dashboard', [DashboardController::class, 'dosen'])->name('dosen.dashboard');
    // Fitur dosen lain ...
    Route::resource('dosen/kelas', KelasController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->names([
            'index' => 'dosen.kelas.index',
            'create' => 'dosen.kelas.create',
            'store' => 'dosen.kelas.store',
            'edit' => 'dosen.kelas.edit',
            'update' => 'dosen.kelas.update',
            'destroy' => 'dosen.kelas.destroy',
        ]);
    // CRUD materi dosen
    Route::resource('dosen/materials', MaterialController::class)
        ->names([
            'index' => 'dosen.materials.index',
            'create' => 'dosen.materials.create',
            'store' => 'dosen.materials.store',
            'edit' => 'dosen.materials.edit',
            'update' => 'dosen.materials.update',
            'destroy' => 'dosen.materials.destroy',
        ]);
    Route::get('dosen/materials/{material}/download', [MaterialController::class, 'download'])->name('dosen.materials.download');
    // CRUD tugas dosen
    Route::resource('dosen/tugas', TugasController::class)
        ->names([
            'index' => 'dosen.tugas.index',
            'create' => 'dosen.tugas.create',
            'store' => 'dosen.tugas.store',
            'edit' => 'dosen.tugas.edit',
            'update' => 'dosen.tugas.update',
            'destroy' => 'dosen.tugas.destroy',
        ]);
    Route::get('dosen/tugas/{tuga}/download', [TugasController::class, 'download'])->name('dosen.tugas.download');
    // CRUD nilai dosen
    Route::resource('dosen/nilai', NilaiController::class)
        ->names([
            'index' => 'dosen.nilai.index',
            'create' => 'dosen.nilai.create',
            'store' => 'dosen.nilai.store',
            'edit' => 'dosen.nilai.edit',
            'update' => 'dosen.nilai.update',
            'destroy' => 'dosen.nilai.destroy',
        ]);
    Route::resource('absensi', App\Http\Controllers\AbsensiController::class)->only(['index']);
});
// Dashboard mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', [DashboardController::class, 'mahasiswa'])->name('mahasiswa.dashboard');
    // Fitur mahasiswa lain ...
});

$totalDosen = \App\Models\User::where('role', 'dosen')->count();
