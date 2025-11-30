<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\Api\AuthController::class)->group(function () {
    // Public routes (tidak perlu token)
    Route::post('register', 'register')->name('register');
    Route::post('login', 'login')->name('login');

    // Protected routes (perlu token Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', 'profile');
        Route::post('profile-update', 'profileUpdate');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
    Route::apiResource('products', \App\Http\Controllers\Api\ProductController::class);
    Route::apiResource('categories', \App\Http\Controllers\Api\CategoryController::class);
    Route::apiResource('warehouses', \App\Http\Controllers\Api\WarehouseController::class);
    Route::apiResource('stock_products', \App\Http\Controllers\Api\StockProductController::class);
    Route::apiResource('customers', \App\Http\Controllers\Api\CustomerController::class);
    Route::apiResource('purchase_items', \App\Http\Controllers\Api\PurchaseItemController::class);
    Route::apiResource('suppliers', \App\Http\Controllers\Api\SupplierController::class);
    Route::apiResource('discounts', \App\Http\Controllers\Api\DiscountController::class);
    Route::apiResource('sales', \App\Http\Controllers\Api\SaleController::class);
    Route::apiResource('sale_guarantes', \App\Http\Controllers\Api\SaleGuaranteController::class);
    Route::apiResource('purchases', \App\Http\Controllers\Api\PurchaseController::class);
    Route::apiResource('purchase_returns', \App\Http\Controllers\Api\PurchaseReturnController::class);
    Route::apiResource('sale_returns', \App\Http\Controllers\Api\SaleReturnController::class);
    Route::apiResource('stock_movements', \App\Http\Controllers\Api\StockMovementController::class);
    Route::apiResource('payment_journals', \App\Http\Controllers\Api\PaymentJournalController::class);
    Route::apiResource('cash_flows', \App\Http\Controllers\Api\CashflowController::class);
    Route::apiResource('stock_adjustments', \App\Http\Controllers\Api\StockAdjustmentController::class);
    Route::apiResource('chart_of_accounts', \App\Http\Controllers\Api\ChartOfAccountController::class);
});
