<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TicketTypeController; // Pastikan ini di-import
use Illuminate\Support\Facades\Route;

// Rute Halaman Utama (Welcome Page)
Route::get('/', function () {
    return view('welcome');
})->name('welcome'); // Tambahkan nama route jika belum ada

// Rute Dashboard (Akses setelah Login dan Verifikasi Email)
Route::get('/dashboard', function () {
    // Tentukan ke mana user akan diarahkan setelah login (Dashboard Umum)
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =================================================================
// RUTE UTAMA (Membutuhkan Autentikasi)
// =================================================================
Route::middleware(['auth', 'verified'])->group(function () { // Gunakan verified juga
    // -------------------------------------------------------------
    // RUTE PROFILE
    // -------------------------------------------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // -------------------------------------------------------------
    // RUTE EVENT (CRUD Lengkap)
    // -------------------------------------------------------------

    /* * Menggunakan Route::resource untuk mendaftarkan semua rute CRUD:
     * - index, show, create, store, edit, update, destroy.
     * Kita menerapkan middleware permission ke masing-masing aksi di bawah ini.
     */
    // Resource Controller Dasar (Hanya untuk show, index)
    Route::resource('events', EventController::class)->only(['index', 'show'])
        ->middleware('permission:view_event'); // Read/List/Detail

    // Override untuk aksi-aksi spesifik yang membutuhkan permission berbeda
    Route::get('/events/create', [EventController::class, 'create'])
        ->name('events.create')
        ->middleware('permission:create_event'); // Create form

    Route::post('/events', [EventController::class, 'store'])
        ->name('events.store')
        ->middleware('permission:create_event'); // Create logic

    Route::get('/events/{event}/edit', [EventController::class, 'edit'])
        ->name('events.edit')
        ->middleware('permission:update_event'); // Update form

    Route::patch('/events/{event}', [EventController::class, 'update'])
        ->name('events.update')
        ->middleware('permission:update_event'); // Update logic

    Route::delete('/events/{event}', [EventController::class, 'destroy'])
        ->name('events.destroy')
        ->middleware('permission:delete_event'); // Delete logic

    // -------------------------------------------------------------
    // RUTE TICKET TYPES (Nested di dalam Events) - PERBAIKAN MIDDLEWARE
    // -------------------------------------------------------------
    Route::prefix('events/{event}')->name('events.')->group(function () {
        // PERUBAHAN DI SINI: Gunakan 'create_event' atau 'update_event' sebagai syarat
        // Logikanya: Jika user bisa create/update event, dia juga bisa manage tiketnya.
        Route::resource('ticket-types', TicketTypeController::class)
            ->except(['index', 'show'])
            ->middleware('permission:create_event'); // <-- DIUBAH DARI 'manage events'
    });
    // AKHIR BLOK TICKET TYPES

    // -------------------------------------------------------------
    // RUTE BOOKING
    // -------------------------------------------------------------
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/events/{event}/buy', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/checkout', [BookingController::class, 'showCheckout'])->name('bookings.checkout');
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'processPayment'])->name('bookings.pay');
    Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'showConfirmation'])->name('bookings.confirmation');


    // -------------------------------------------------------------
    // RUTE ADMIN AREA (DILINDUNGI OLEH PERMISSION ADMIN)
    // -------------------------------------------------------------
    Route::prefix('admin')->name('admin.')->middleware('permission:manage_users')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

});

require __DIR__.'/auth.php';
