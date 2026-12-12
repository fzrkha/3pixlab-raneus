<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManageAdminController;

Route::get('/', [MainController::class, 'index']);

Route::get('/saya-admin', [SesiController::class, 'index']);