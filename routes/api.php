<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('user', \App\Http\Controllers\Api\UserController::class);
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
Route::apiResource('categories', \App\Http\Controllers\Api\CategoryController::class);
Route::apiResource('purchases', \App\Http\Controllers\Api\PurchaseController::class);


// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
