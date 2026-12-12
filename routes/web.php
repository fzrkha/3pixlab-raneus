<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManageAdminController;

Route::middleware('guest', 'noCache')->group(function () {
    Route::get('/', [MainController::class, 'index']);
    Route::get('/package', [MainController::class, 'package']);


    Route::get('/saya-admin', [SesiController::class, 'index'])->name('login');
    Route::post('/saya-admin', [SesiController::class, 'login']);
});

Route::middleware(['auth', 'noCache'])->group(function() {
    Route::get('/logout', [SesiController::class, 'logout']);

    Route::get('/admin', [AdminController::class, 'index']);
    Route::resource('/admin/admins', ManageAdminController::class);

    Route::get('/admin/booking', [BookingController::class, 'index']);

    Route::get('/admin/package/img', [PackageController::class, 'gallery']);
    Route::post('/admin/package/img', [PackageController::class, 'storeImage']);
    Route::delete('/admin/package/img/{id}', [PackageController::class, 'destroyImage']);
    Route::put('/admin/package/img/{id}', [PackageController::class, 'updateImage']);
    Route::put('/admin/package/img/{id}/utama', [PackageController::class, 'updateMainImage']);
    Route::resource('/admin/package', PackageController::class);
});