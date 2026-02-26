<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/stock-transfers', [StockTransferController::class, 'store']);
    Route::get('/inventory', [InventoryController::class, 'index']); 
    Route::get('/warehouses/{id}/inventory', [InventoryController::class, 'warehouseInventory']);



});

