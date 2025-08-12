<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Dashboard\DashboardController;


use App\Http\Controllers\Ranap\RanapController;
use App\Http\Controllers\Rajal\RajalController;

use App\Http\Controllers\Pasien\PasienController;
use App\Http\Controllers\ObatTindakan\ObatTindakanController;
use App\Http\Controllers\Tindakan\TindakanController;

use App\Http\Controllers\Pengaturan\PengaturanController;


Route::prefix('/login')->group(function () {
    Route::get('/', [LoginController::class, 'main'])->name('login');
    Route::post('/authtenticate', [LoginController::class, 'authtenticate'])->name('authtenticate');
});

Route::group(['middleware' => 'role:ADMIN|PUSKESMAS|DINKES|RANAP|RAJAL'], function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    # DASHBOARD start
    Route::get('/', [DashboardController::class, 'main'])->name('dashboard');
    # DASHBOARD end

    # PENGGUNA start
    Route::prefix('/user')->group(function () {
        Route::get('/', [UserController::class, 'main'])->name('user');
        Route::get('/form', [UserController::class, 'form'])->name('user-form');
        Route::post('/store', [UserController::class, 'store'])->name('user-store');
        Route::delete('/destroy', [UserController::class, 'destroy'])->name('user-destroy');
    });
    # PENGGUNA end

    # RANAP start
    Route::prefix('/ranap')->group(function () {
        Route::get('/', [RanapController::class, 'main'])->name('ranap');
        Route::get('/form', [RanapController::class, 'form'])->name('ranap-form');
        Route::post('/store', [RanapController::class, 'store'])->name('ranap-store');
        Route::delete('/destroy', [RanapController::class, 'destroy'])->name('ranap-destroy');
    });
    # RANAP end

    # RAJAL start
    Route::prefix('/rajal')->group(function () {
        Route::get('/', [RajalController::class, 'main'])->name('rajal');
        Route::get('/form', [RajalController::class, 'form'])->name('rajal-form');
        Route::get('/find-by-norm', [RajalController::class, 'findByNorm'])->name('rajal-findByNorm');
        Route::post('/store', [RajalController::class, 'store'])->name('rajal-store');
        Route::delete('/destroy', [RajalController::class, 'destroy'])->name('rajal-destroy');
    });
    # RAJAL end

    # DATA MASTER start
    Route::prefix('/pasien')->group(function () {
        Route::get('/', [PasienController::class, 'main'])->name('pasien');
        Route::get('/form', [PasienController::class, 'form'])->name('pasien-form');
        Route::post('/store', [PasienController::class, 'store'])->name('pasien-store');
        Route::delete('/destroy', [PasienController::class, 'destroy'])->name('pasien-destroy');
    });
    Route::prefix('/obat-tindakan')->group(function () {
        Route::get('/', [ObatTindakanController::class, 'main'])->name('obat-tindakan');
        Route::get('/form', [ObatTindakanController::class, 'form'])->name('obat-tindakan-form');
        Route::post('/store', [ObatTindakanController::class, 'store'])->name('obat-tindakan-store');
        Route::delete('/destroy', [ObatTindakanController::class, 'destroy'])->name('obat-tindakan-destroy');
    });
    Route::prefix('/tindakan')->group(function () {
        Route::get('/', [TindakanController::class, 'main'])->name('tindakan');
        Route::get('/form', [TindakanController::class, 'form'])->name('tindakan-form');
        Route::post('/store', [TindakanController::class, 'store'])->name('tindakan-store');
        Route::delete('/destroy', [TindakanController::class, 'destroy'])->name('tindakan-destroy');
    });
    # DATA MASTER end

    # PENGATURAN start
    Route::prefix('/pengaturan')->group(function () {
        Route::get('/', [PengaturanController::class, 'main'])->name('pengaturan');
        Route::post('/store', [PengaturanController::class, 'store'])->name('pengaturan-store');
    });
    # PENGATURAN end
});
