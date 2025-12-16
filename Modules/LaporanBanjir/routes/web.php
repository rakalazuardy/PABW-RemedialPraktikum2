<?php

use Illuminate\Support\Facades\Route;
use Modules\LaporanBanjir\Http\Controllers\LaporanBanjirController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('laporanbanjirs', LaporanBanjirController::class)->names('laporanbanjir');

    Route::get('laporanbanjir', [LaporanBanjirController::class, 'index'])->name('laporanbanjir.index');
    Route::get('laporanbanjir/data', [LaporanBanjirController::class, 'getData'])->name('laporanbanjir.data');
    Route::post('laporanbanjir', [LaporanBanjirController::class, 'store'])->name('laporanbanjir.store');
    Route::get('laporanbanjir/{id}/edit', [LaporanBanjirController::class, 'edit'])->name('laporanbanjir.edit');
    Route::delete('laporanbanjir/{id}', [LaporanBanjirController::class, 'destroy'])->name('laporanbanjir.destroy');
});
