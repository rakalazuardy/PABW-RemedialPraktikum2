<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Modules\LokasiSensor\Http\Controllers\LokasiSensorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/', function () {
    return view('index');
});



    Route::get('lokasisensor', [LokasiSensorController::class, 'index'])->name('lokasisensor.index');
    Route::get('lokasisensor/data', [LokasiSensorController::class, 'getData'])->name('lokasisensor.data');
    Route::post('lokasisensor', [LokasiSensorController::class, 'store'])->name('lokasisensor.store');
    Route::get('lokasisensor/{id}/edit', [LokasiSensorController::class, 'edit'])->name('lokasisensor.edit');
    Route::delete('lokasisensor/{id}', [LokasiSensorController::class, 'destroy'])->name('lokasisensor.destroy');

});

require __DIR__.'/auth.php';
