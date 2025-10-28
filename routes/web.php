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

// =================================================================
// RUTE DASHBOARD (INI BAGIAN YANG DIPERBAIKI)
// =================================================================
// Rute ini HANYA menampilkan view 'dashboard'.
// Logika redirect saat login SUDAH ADA di AuthenticatedSessionController.
Route::get('/dashboard', function () {
    // Tentukan ke mana user akan diarahkan setelah login (Dashboard Umum untuk Attendee)
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard'); // Arahkan admin ke dashboard admin
    } elseif (auth()->user()->isOrganizer()) {
         return view('dashboard'); // Organizer bisa lihat dashboard umum (misal: event saya)
    } else {
         return view('dashboard'); // Attendee lihat dashboard umum (misal: tiket saya)
    }
})->middleware(['auth', 'verified'])->name('dashboard');
// =================================================================
// AKHIR PERBAIKAN
// =================================================================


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
    Route::resource('events', EventController::class)->only(['index', 'show']);
        // ->middleware('permission:view_event'); // Read/List/Detail - Boleh dilihat semua user terautentikasi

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

    // Rute untuk melihat daftar attendees/peserta (dari langkah Anda sebelumnya)
    Route::get('/events/{event}/attendees', [EventController::class, 'showAttendees'])
        ->name('events.attendees')
        ->middleware('permission:update_event'); // Organizer perlu izin update event untuk lihat peserta

    // --- RUTE BARU CHECK-IN SCANNER (MULAI DARI SINI) ---
    Route::get('/events/{event}/checkin', [EventController::class, 'showCheckInScanner'])
        ->name('events.checkin.scanner')
        ->middleware('permission:update_event'); // Hanya organizer event yg bisa scan
    // --- AKHIR RUTE BARU SCANNER ---


    // -------------------------------------------------------------
    // RUTE TICKET TYPES (Nested di dalam Events) - PERBAIKAN MIDDLEWARE
    // -------------------------------------------------------------
    Route::prefix('events/{event}')->name('events.')->group(function () {
        // PERUBAHAN DI SINI: Gunakan 'create_event' atau 'update_event' sebagai syarat
        // Logikanya: Jika user bisa create/update event, dia juga bisa manage tiketnya.
        Route::resource('ticket-types', TicketTypeController::class)
            ->except(['index', 'show'])
            ->middleware('permission:update_event'); // <-- DIUBAH DARI 'manage events' menjadi 'update_event'
    });
    // AKHIR BLOK TICKET TYPES

    // -------------------------------------------------------------
    // RUTE BOOKING
    // -------------------------------------------------------------
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index'); // Halaman "Tiket Saya"
    // Route::post('/events/{event}/buy', [BookingController::class, 'store'])->name('bookings.store'); // Nama rute ini salah, pakai yg bawah
    Route::post('/events/{event}/bookings', [BookingController::class, 'store'])->name('bookings.store'); // Proses beli tiket
    Route::get('/bookings/{booking}/checkout', [BookingController::class, 'showCheckout'])->name('bookings.checkout'); // Halaman pilih pembayaran
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'processPayment'])->name('bookings.pay'); // Proses (simulasi) pembayaran
    Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'showConfirmation'])->name('bookings.confirmation'); // Halaman lihat tiket & QR


    // -------------------------------------------------------------
    // RUTE ADMIN AREA (DILINDUNGI OLEH PERMISSION ADMIN)
    // -------------------------------------------------------------
    // PERBAIKAN: Gunakan permission yg benar: 'manage users'
    Route::prefix('admin')->name('admin.')->middleware('permission:manage users')->group(function () {
        // PERBAIKAN: Method controller AdminController adalah 'dashboard', bukan 'index'
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        // PERBAIKAN: Gunakan UserController untuk mengelola user
        Route::resource('users', UserController::class)->only(['index']); // <-- Sementara hanya index
        // TODO: Tambahkan edit, update, destroy untuk user jika diperlukan
    });

});

// --- RUTE BARU PROSES CHECK-IN (MULAI DARI SINI) ---
// Rute ini di luar grup utama agar bisa diakses via Fetch/AJAX dari scanner
// Tapi tetap memerlukan user login (middleware 'auth')
Route::post('/checkin/process', [EventController::class, 'processCheckIn'])
        ->name('checkin.process')
        ->middleware('auth'); // Pastikan hanya user terautentikasi (Organizer dicek di controller)
// --- AKHIR RUTE BARU PROSES CHECK-IN ---

require __DIR__.'/auth.php';

