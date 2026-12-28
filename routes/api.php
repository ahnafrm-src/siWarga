<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KepalaKeluargaController;
use App\Http\Controllers\Api\AnggotaKeluargaController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ExportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    // Route::get('kepala-keluarga', [KepalaKeluargaController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);

        Route::get('dashboard', [DashboardController::class, 'index']);


        // Route::apiResource('kepala-keluarga', KepalaKeluargaController::class)->middleware('role:kepala');
        Route::prefix('kepala-keluarga')->group(function () {

            Route::get('{kepala_keluarga}', [KepalaKeluargaController::class, 'show']);  
            Route::put('{kepala_keluarga}', [KepalaKeluargaController::class, 'update'])->middleware('role:rt,kepala');

            Route::middleware('role:rt')->group(function () {
                Route::get('/', [KepalaKeluargaController::class, 'index']);
                Route::post('/', [KepalaKeluargaController::class, 'store']);
                Route::delete('{kepala_keluarga}', [KepalaKeluargaController::class, 'destroy']);
            });
        });



        Route::apiResource('/kepala-keluarga.anggota', AnggotaKeluargaController::class)
            ->except(['index'])->parameters(['anggota' => 'anggota']);

        Route::get('export-excel', [ExportController::class, 'excel']);
        Route::get('export-pdf', [ExportController::class, 'pdf']);
    });
});
