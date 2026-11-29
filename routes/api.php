<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HabitacionController;
use App\Http\Controllers\Api\V1\HuespedController;
use App\Http\Controllers\Api\V1\ReservacionController;
use App\Http\Controllers\Api\V1\ServicioController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // ---- Públicas ----
    Route::post('login', [AuthController::class, 'login']);
    Route::post('registro', [AuthController::class, 'registro']);
    Route::get('habitaciones', [HabitacionController::class, 'index']);
    Route::get('habitaciones/{id}', [HabitacionController::class, 'show']);
    Route::post('reservar', [ReservacionController::class, 'reservar']);

    // ---- Cualquier usuario con sesión ----
    Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);

    // ---- Solo administrador ----
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::post('habitaciones', [HabitacionController::class, 'store']);
        Route::put('habitaciones/{id}', [HabitacionController::class, 'update']);
        Route::delete('habitaciones/{id}', [HabitacionController::class, 'destroy']);

        Route::get('huespedes', [HuespedController::class, 'index']);
        Route::get('huespedes/{id}', [HuespedController::class, 'show']);
        Route::post('huespedes', [HuespedController::class, 'store']);
        Route::put('huespedes/{id}', [HuespedController::class, 'update']);
        Route::delete('huespedes/{id}', [HuespedController::class, 'destroy']);

        Route::get('servicios', [ServicioController::class, 'index']);
        Route::get('servicios/{id}', [ServicioController::class, 'show']);
        Route::post('servicios', [ServicioController::class, 'store']);
        Route::put('servicios/{id}', [ServicioController::class, 'update']);
        Route::delete('servicios/{id}', [ServicioController::class, 'destroy']);

        Route::get('reservaciones', [ReservacionController::class, 'index']);
        Route::get('reservaciones/{id}', [ReservacionController::class, 'show']);
        Route::post('reservaciones', [ReservacionController::class, 'store']);
        Route::put('reservaciones/{id}', [ReservacionController::class, 'update']);
        Route::delete('reservaciones/{id}', [ReservacionController::class, 'destroy']);
    });
});