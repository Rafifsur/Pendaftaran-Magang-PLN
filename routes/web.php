<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Livewire\User\Dashboard; // Dashboard Pengguna
use App\Livewire\User\PendaftaranForm;
use App\Livewire\User\Persyaratan;
use App\Livewire\User\Timeline;
use App\Livewire\User\Hasil;
use App\Livewire\User\About;
use App\Livewire\Home; // Jika Anda memiliki halaman Home terpisah
use App\Livewire\Admin\Dashboard as AdminDashboard; // Dashboard Admin
use App\Livewire\Admin\PendaftaranManagement;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Admin\AdminManagement;
use App\Livewire\Admin\Reports;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute
| ini dimuat oleh RouteServiceProvider dalam grup yang
| berisi middleware "web". Sekarang buat sesuatu yang hebat!
|
*/

// Rute Publik
// Rute utama '/' sekarang mengarah ke AdminDashboard.
// Akses akan divalidasi di dalam komponen AdminDashboard itu sendiri.
Route::get('/', AdminDashboard::class)->name('dashboard'); // Mengarahkan root ke AdminDashboard

// Rute yang Dilindungi (Memerlukan Autentikasi)
Route::middleware(['auth'])->group(function () {
    // File access routes - untuk mengakses file upload pendaftaran dengan proper authorization
    Route::get('/files/{type}/{filename}', [App\Http\Controllers\FileController::class, 'servePendaftaranFile'])
        ->name('files.serve')
        ->where(['type' => 'surat_pengantar_kp|kartu_identitas|cv', 'filename' => '.*']);
    Route::get('/files/download/{type}/{filename}', [App\Http\Controllers\FileController::class, 'downloadPendaftaranFile'])
        ->name('files.download')
        ->where(['type' => 'surat_pengantar_kp|kartu_identitas|cv', 'filename' => '.*']);

    // Rute Dashboard Pengguna
    // Ini adalah dashboard default untuk peran 'user' setelah login.
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // Rute-rute pengguna lainnya
    Route::get('/pendaftaran', PendaftaranForm::class)->name('pendaftaran.create');
    Route::get('/pendaftaran/edit/{id}', PendaftaranForm::class)->name('pendaftaran.edit');
    Route::get('/persyaratan', Persyaratan::class)->name('persyaratan');
    Route::get('/timeline', Timeline::class)->name('timeline');
    Route::get('/about', About::class)->name('about');
    Route::get('/hasil', Hasil::class)->name('hasil');

    // Rute Logout untuk pengguna biasa
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/'); // Arahkan kembali ke halaman beranda/login
    })->name('logout');

    // Rute Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Rute Admin dan Superadmin
// Rute-rute ini dilindungi oleh middleware 'auth'.
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard Admin
    // Akses dikontrol di dalam komponen Livewire AdminDashboard (metode mount()).
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    
    // Rute-rute untuk Admin (akses oleh admin dan superadmin)
    // PENTING: Jika Anda tidak menggunakan middleware 'role' di sini,
    // Anda HARUS menerapkan pengecekan peran di metode mount() setiap komponen ini.
    Route::get('/pendaftaran-management', PendaftaranManagement::class)->name('pendaftaranmanagement');
    Route::get('/users', UserManagement::class)->name('users');
    Route::get('/reports', Reports::class)->name('reports');
    
    // Export routes for admin
    Route::get('/export/csv', [App\Http\Controllers\ExportController::class, 'exportCSV'])->name('export.csv');
    Route::get('/export/excel', [App\Http\Controllers\ExportController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/pdf', [App\Http\Controllers\ExportController::class, 'exportPDF'])->name('export.pdf');
    
    // Reports export routes
    Route::get('/reports/export/overview', [App\Http\Controllers\ReportsController::class, 'exportOverview'])->name('reports.export.overview');
    Route::get('/reports/export/pendaftaran', [App\Http\Controllers\ReportsController::class, 'exportPendaftaran'])->name('reports.export.pendaftaran');
    Route::get('/reports/export/users', [App\Http\Controllers\ReportsController::class, 'exportUsers'])->name('reports.export.users');
    Route::get('/reports/export/activities', [App\Http\Controllers\ReportsController::class, 'exportActivities'])->name('reports.export.activities');
    
    // Settings page removed per request
    
    // Rute-rute khusus untuk SuperAdmin (akses hanya oleh superadmin)
    // PENTING: Anda HARUS menerapkan pengecekan peran di metode mount() setiap komponen ini.
    Route::get('/admins', AdminManagement::class)->name('admins');
    
    // Rute Logout untuk Admin (opsional, bisa pakai logout umum)
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/admin/dashboard'); // Arahkan kembali ke halaman login admin
    })->name('logout');

    // Admin profile (separate page for admin to edit their profile)
    Route::get('/profile', [ProfileController::class, 'editAdmin'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'updateAdmin'])->name('profile.update');
});

// Sertakan rute autentikasi Breeze/Fortify
require __DIR__.'/auth.php';
