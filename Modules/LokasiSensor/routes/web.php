<?php

use Illuminate\Support\Facades\Route;
use Modules\LokasiSensor\Http\Controllers\LokasiSensorController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('lokasisensors', LokasiSensorController::class)->names('lokasisensor');

    Route::get('lokasisensor', [LokasiSensorController::class, 'index'])->name('lokasisensor.index');
    Route::get('lokasisensor/data', [LokasiSensorController::class, 'getData'])->name('lokasisensor.data');
    Route::post('lokasisensor', [LokasiSensorController::class, 'store'])->name('lokasisensor.store');
    Route::get('lokasisensor/{id}/edit', [LokasiSensorController::class, 'edit'])->name('lokasisensor.edit');
    Route::delete('lokasisensor/{id}', [LokasiSensorController::class, 'destroy'])->name('lokasisensor.destroy');
});
