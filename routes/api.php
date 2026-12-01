<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, RiderController};

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'role:rider'])->prefix('rider')->group(function () {
    Route::get('orders', [RiderController::class, 'orders']);
    Route::post('scan', [RiderController::class, 'scan'])->middleware('permission:deliveries.scan');
    Route::post('deliveries/{delivery}/signature', [RiderController::class, 'sign'])->middleware('permission:deliveries.sign');
    Route::post('logout', [RiderController::class, 'logout']);
});
