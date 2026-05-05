<?php

use App\Http\Controllers\LicenseManagerController;
use Illuminate\Support\Facades\Route;


    Route::get('/', [LicenseManagerController::class, 'index'])->name('licenses.index');
    Route::post('/', [LicenseManagerController::class, 'store'])->name('licenses.store');
    Route::delete('/{license}', [LicenseManagerController::class, 'destroy'])->name('licenses.destroy');

