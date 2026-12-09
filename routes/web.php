<?php

use App\Http\Controllers\FundExpenseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('home');

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Transparansi dana untuk publik
Route::get('/transparansi-dana', [FundExpenseController::class, 'index'])
    ->name('fund-transparency.index');

// Route pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard pengguna
    Route::get('/dashboard', [HomeController::class, 'dashboard'])
        ->name('dashboard');

    // Fitur khusus donatur
    Route::middleware('role:donatur')->group(function () {

        // Formulir donasi
        Route::get('/donasi/create', [DonationController::class, 'create'])
            ->name('donation.create');

        // Mengirim pengajuan donasi
        Route::post('/donasi', [DonationController::class, 'store'])
            ->name('donation.store');

        // Upload bukti resi donasi pakaian
        Route::post('/donasi/{donation}/resi', [DonationController::class, 'uploadReceipt'])
            ->name('donation.receipt');

        // Upload bukti transfer donasi dana
        Route::post('/donasi/{donation}/bukti-transfer', [DonationController::class, 'uploadTransferProof'])
            ->name('donation.transfer-proof');
    });

    // Semua fitur khusus admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            // Dashboard admin
            Route::get('/dashboard', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            // Menambahkan bencana
            Route::post('/bencana', [AdminController::class, 'storeDisaster'])
                ->name('disasters.store');

            // Mengarsipkan bencana
            Route::patch('/bencana/{disaster}/arsipkan', [AdminController::class, 'archiveDisaster'])
                ->name('disasters.archive');

            // Mengaktifkan kembali bencana
            Route::patch('/bencana/{disaster}/aktifkan', [AdminController::class, 'restoreDisaster'])
                ->name('disasters.restore');

            // Mengubah status donasi
            Route::patch('/donasi/{donation}', [AdminController::class, 'updateDonation'])
                ->name('donations.update');

            // Menampilkan formulir pengeluaran dana
            Route::get('/pengeluaran-dana/create', [FundExpenseController::class, 'create'])
                ->name('fund-expenses.create');

            // Menyimpan pengeluaran dana
            Route::post('/pengeluaran-dana', [FundExpenseController::class, 'store'])
                ->name('fund-expenses.store');

            // Menghapus catatan pengeluaran dana
            Route::delete('/pengeluaran-dana/{fundExpense}', [FundExpenseController::class, 'destroy'])
                ->name('fund-expenses.destroy');
        });
});
