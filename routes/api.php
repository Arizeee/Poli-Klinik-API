<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PoliController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('poli', PoliController::class)->parameters(['poli' => 'id']);
    Route::apiResource('pegawai', PegawaiController::class)->parameters(['pegawai' => 'id']);
    Route::apiResource('pasien', PasienController::class)->parameters(['pasien' => 'id']);
});
