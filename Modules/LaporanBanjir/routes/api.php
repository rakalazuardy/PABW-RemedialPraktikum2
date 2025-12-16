<?php

use Illuminate\Support\Facades\Route;
use Modules\LaporanBanjir\Http\Controllers\LaporanBanjirController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('laporanbanjirs', LaporanBanjirController::class)->names('laporanbanjir');
});
