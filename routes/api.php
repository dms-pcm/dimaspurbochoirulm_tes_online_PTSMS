<?php

use App\Http\Controllers\Api\{AuthController, ProductController, PurchaseController};

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    Route::post('product/store', [ProductController::class, 'store']);
    Route::put('product/update/{id}', [ProductController::class, 'update']);
    Route::delete('product/delete/{id}', [ProductController::class, 'destroy']);
    Route::get('product/list', [ProductController::class, 'list']);

    Route::post('purchase/store', [PurchaseController::class, 'store']);
    Route::get('purchase/show/{id}', [PurchaseController::class, 'show']);
    Route::put('purchase/update/{id}', [PurchaseController::class, 'update']);
    Route::delete('purchase/delete/{id}', [PurchaseController::class, 'destroy']);
    Route::get('purchase/list', [PurchaseController::class, 'list']);

    Route::get('/report/purchases', [PurchaseController::class, 'purchases']);
});