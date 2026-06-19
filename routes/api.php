<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AuthController;

// Rute Publik (Tanpa Login)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::apiResource('medicines', MedicineController::class);

// Rute Terproteksi (Wajib Login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('sales', [SaleController::class, 'store']);
    Route::post('logout', [AuthController::class, 'logout']);
});