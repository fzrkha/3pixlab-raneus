<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManageAdminController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;

// API Publik untuk Kalender & Validasi Kode Custom
Route::get('/api/calendar-data', [MainController::class, 'calendarData'])->name('api.calendar');
Route::get('/api/check-custom-code', [MainController::class, 'checkCustomCode'])->name('api.custom-code');

Route::get('/', [MainController::class, 'index']);

Route::get('/package', [MainController::class, 'package']);

// Form Booking, Pembayaran QRIS Dinamis & Invoice Pelanggan
Route::get('/booking', [MainController::class, 'booking'])->name('booking.form');
Route::post('/booking', [MainController::class, 'storeBooking'])->name('booking.store');
Route::get('/booking/payment/{invoice}', [MainController::class, 'payment'])->name('booking.payment');
Route::post('/booking/payment/{invoice}', [MainController::class, 'confirmPayment'])->name('booking.payment.confirm');
Route::get('/booking/invoice/{invoice}', [MainController::class, 'invoice'])->name('booking.invoice');

// Check Invoice & Pengajuan Pembatalan oleh Pelanggan
Route::get('/check', [MainController::class, 'checkInvoice'])->name('booking.check');
Route::post('/check/cancel', [MainController::class, 'requestCancelBooking'])->name('booking.check.cancel');

Route::middleware('guest', 'noCache')->group(function () {
    Route::get('/login', [SesiController::class, 'index'])->name('login');
    Route::post('/login', [SesiController::class, 'login']);
});

Route::middleware(['auth', 'noCache'])->group(function () {
    Route::get('/logout', [SesiController::class, 'logout']);

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/admins', ManageAdminController::class);

    // Manajemen Booking (Gabungan Booking Aktif & Riwayat Pesanan Diterima)
    Route::get('/admin/booking', [BookingController::class, 'index'])->name('admin.booking.index');
    Route::post('/admin/booking/{id}/cancel', [BookingController::class, 'cancelBooking'])->name('admin.booking.cancel');
    Route::post('/admin/booking/{id}/finish', [BookingController::class, 'finishBooking'])->name('admin.booking.finish');
    Route::post('/admin/booking/{id}/update-completion', [BookingController::class, 'updateCompletion'])->name('admin.booking.updateCompletion');

    // Aksi Terima / Tolak Request Booking (Dipanggil dari Dashboard Admin)
    Route::post('/admin/request/{id}/accept', [BookingController::class, 'acceptRequest'])->name('admin.request.accept');
    Route::post('/admin/request/{id}/decline', [BookingController::class, 'declineRequest'])->name('admin.request.decline');
    Route::delete('/admin/request/{id}', [BookingController::class, 'destroyRequest'])->name('admin.request.destroy');

    // Manajemen Pesanan Ditolak (Declined -> Refund 100% DP)
    Route::get('/admin/pesanan-ditolak', [BookingController::class, 'declined'])->name('admin.declined.index');
    Route::delete('/admin/pesanan-ditolak/{id}', [BookingController::class, 'destroyDeclined'])->name('admin.declined.destroy');

    // Manajemen Kalender, Jam Ketersediaan, dan Event
    Route::get('/admin/event', [EventController::class, 'index'])->name('admin.event.index');
    Route::post('/admin/event', [EventController::class, 'store'])->name('admin.event.store');
    Route::delete('/admin/event/{id}', [EventController::class, 'destroy'])->name('admin.event.destroy');
    Route::post('/admin/schedule/monthly', [EventController::class, 'saveMonthlySchedule'])->name('admin.schedule.monthly');
    Route::post('/admin/schedule/daily-batch', [EventController::class, 'saveDailyBatchSchedule'])->name('admin.schedule.daily');

    Route::get('/admin/package/img', [PackageController::class, 'gallery']);
    Route::post('/admin/package/img', [PackageController::class, 'storeImage']);
    Route::delete('/admin/package/img/{id}', [PackageController::class, 'destroyImage']);
    Route::put('/admin/package/img/{id}', [PackageController::class, 'updateImage']);
    Route::put('/admin/package/img/{id}/utama', [PackageController::class, 'updateMainImage']);
    Route::resource('/admin/package', PackageController::class);

    Route::get('/admin/profil', [ProfileController::class, 'index']);
    Route::put('/admin/profil', [ProfileController::class, 'update']);
    Route::post('/admin/profil/qris', [ProfileController::class, 'updateQris'])->name('admin.profil.qris');
});