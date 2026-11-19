<?php

use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::apiResource('clients', ClientController::class);

Route::post('clients/{client}/orders', [ClientController::class, 'addOrder']);
Route::post('clients/{client}/comments', [ClientController::class, 'addComment']);
Route::post('clients/{client}/labels/{label}', [ClientController::class, 'attachLabel']);

Route::get('orders', [OrderController::class, 'index']);
Route::get('orders/{order}', [OrderController::class, 'show']);
Route::post('orders/{order}/comments', [OrderController::class, 'addComment']);
Route::post('orders/{order}/labels/{label}', [OrderController::class, 'attachLabel']);
