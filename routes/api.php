<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- Public ---
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

// --- Protected ---
Route::middleware('jwt.auth')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Customers
    Route::apiResource('customers', CustomerController::class);

    // Vehicles
    Route::apiResource('vehicles', VehicleController::class);

    // Workshop Services
    Route::apiResource('services', ServiceController::class);

    // Products / Parts
    Route::apiResource('products', ProductController::class);

    // Orders of Service
    Route::prefix('os')->name('os.')->group(function () {
        Route::get('/', [OrderServiceController::class, 'index'])->name('index');
        Route::post('/', [OrderServiceController::class, 'store'])->name('store');
        Route::get('{orderService}', [OrderServiceController::class, 'show'])->name('show');
        Route::put('{orderService}', [OrderServiceController::class, 'update'])->name('update');

        // Status transition
        Route::patch('{orderService}/status', [OrderServiceController::class, 'changeStatus'])->name('status');

        // Items
        Route::post('{orderService}/items', [OrderServiceController::class, 'addItem'])->name('items.add');
        Route::delete('{orderService}/items/{itemId}', [OrderServiceController::class, 'removeItem'])->name('items.remove');
    });
});
