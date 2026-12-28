<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LoanController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureUser;
use Illuminate\Support\Facades\Route;

Route::get('/', [InventoryController::class, 'home'])->name('home');
Route::get('/konfirmasi', fn () => view('konfirmasi', ['nama_barang' => request('nama_barang', 'barang')]))->name('konfirmasi');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(EnsureUser::class)->group(function () {
    Route::get('/barang', [InventoryController::class, 'index'])->name('items.index');
    Route::get('/barang/{item}', [InventoryController::class, 'show'])->name('items.show');
    Route::get('/form/{item}', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/form/{item}', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/profil', [LoanController::class, 'profile'])->name('profile');
    Route::get('/profil/ubah', [LoanController::class, 'editProfileForm'])->name('profile.edit');
    Route::put('/profil', [LoanController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profil/pinjaman', [LoanController::class, 'loans'])->name('loans.index');
    Route::put('/profil/pinjaman/{loan}', [LoanController::class, 'updateLoan'])->name('loans.update');
    Route::get('/profil/notifikasi', [LoanController::class, 'notifications'])->name('notifications.index');
    Route::post('/profil/notifikasi/baca', [LoanController::class, 'markNotificationsRead'])->name('notifications.read');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'adminCreate'])->name('login');
    Route::post('/login', [AuthController::class, 'adminLogin'])->name('login.store');
    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('logout');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/barang', [AdminController::class, 'items'])->name('items.index');
        Route::post('/barang', [AdminController::class, 'storeItem'])->name('items.store');
        Route::post('/barang/{item}', [AdminController::class, 'updateItem'])->name('items.update');
        Route::delete('/barang/{item}', [AdminController::class, 'destroyItem'])->name('items.destroy');

        Route::get('/peminjaman', [AdminController::class, 'loans'])->name('loans.index');
        Route::post('/peminjaman/{loan}/approve', [AdminController::class, 'approveLoan'])->name('loans.approve');
        Route::post('/peminjaman/{loan}/reject', [AdminController::class, 'rejectLoan'])->name('loans.reject');
        Route::post('/peminjaman/{loan}/return', [AdminController::class, 'returnLoan'])->name('loans.return');

        Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
        Route::post('/pengguna', [AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/pengguna/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/laporan', [AdminController::class, 'reportsIndex'])->name('reports.index');
        Route::get('/laporan/export', [AdminController::class, 'export'])->name('reports.export');
    });
});
