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

// API Publik untuk Kalender & Validasi Kode Custom
Route::get('/api/calendar-data', [MainController::class, 'calendarData'])->name('api.calendar');
Route::get('/api/check-custom-code', [MainController::class, 'checkCustomCode'])->name('api.custom-code');

Route::middleware('guest', 'noCache')->group(function () {
    Route::get('/', [MainController::class, 'index']);
    Route::get('/package', [MainController::class, 'package']);

    // Form Booking Pelanggan
    Route::get('/booking', [MainController::class, 'booking'])->name('booking.form');
    Route::post('/booking', [MainController::class, 'storeBooking'])->name('booking.store');
    Route::get('/booking/payment/{invoice}', [MainController::class, 'payment'])->name('booking.payment');

    Route::get('/saya-admin', [SesiController::class, 'index'])->name('login');
    Route::post('/saya-admin', [SesiController::class, 'login']);
});

Route::middleware(['auth', 'noCache'])->group(function () {
    Route::get('/logout', [SesiController::class, 'logout']);

    Route::get('/admin', [AdminController::class, 'index']);
    Route::resource('/admin/admins', ManageAdminController::class);

    Route::get('/admin/booking', [BookingController::class, 'index']);

    // Manajemen Kalender, Jam Ketersediaan (Lapis 1 & 2), dan Event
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

    // Manajemen Request Booking (Pending -> Terima / Tolak / Hapus)
    Route::get('/admin/request', [BookingController::class, 'requests'])->name('admin.request.index');
    Route::post('/admin/request/{id}/accept', [BookingController::class, 'acceptRequest'])->name('admin.request.accept');
    Route::post('/admin/request/{id}/decline', [BookingController::class, 'declineRequest'])->name('admin.request.decline');
    Route::delete('/admin/request/{id}', [BookingController::class, 'destroyRequest'])->name('admin.request.destroy');

    // Manajemen Pesanan Ditolak (Declined -> Refund 100% DP)
    Route::get('/admin/pesanan-ditolak', [BookingController::class, 'declined'])->name('admin.declined.index');
    Route::delete('/admin/pesanan-ditolak/{id}', [BookingController::class, 'destroyDeclined'])->name('admin.declined.destroy');

    Route::post('/admin/booking/{id}/cancel', [BookingController::class, 'cancelBooking'])->name('admin.booking.cancel');
    Route::post('/admin/booking/{id}/finish', [BookingController::class, 'finishBooking'])->name('admin.booking.finish');

    // Manajemen Pesanan Diterima (Accepted)
    Route::get('/admin/pesanan-diterima', [BookingController::class, 'accepted'])->name('admin.accepted.index');
    Route::post('/admin/pesanan-ditolak/{id}/kirim-refund', [BookingController::class, 'sendRefundNotification'])->name('admin.declined.send-refund');
});