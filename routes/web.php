<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\Admin\UserController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// Admin route group
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware([\App\Http\Middleware\Authenticate::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.store',
            'edit' => 'users.edit',
            'update' => 'users.update',
            'destroy' => 'users.destroy',
        ]);
    });
});

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::post('/admin/logout', function (Request $request) {
    Auth::logout();                      // Logout dari sistem
    $request->session()->invalidate();   // Hapus session
    $request->session()->regenerateToken(); // Regenerasi token CSRF

    return redirect('/admin/login')->with('success', 'Anda telah logout.');
})->name('admin.logout');


Route::get('/datadiri', [DataDiriController::class, 'index'])->name('datadiri');


Route::resource('aktivitas', AktivitasController::class)
    ->parameters(['aktivitas' => 'aktivitas'])
    ->names([
        'index' => 'aktivitas.index',
        'create' => 'aktivitas.create',
        'store' => 'aktivitas.store',
        'edit' => 'aktivitas.edit',
        'update' => 'aktivitas.update',
        'destroy' => 'aktivitas.destroy',
    ]);

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
