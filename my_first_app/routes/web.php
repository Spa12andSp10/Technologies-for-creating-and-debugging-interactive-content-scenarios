<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ResultsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/form', [FormController::class, 'create']);
Route::post('/form', [FormController::class, 'store']);
Route::get('/form/success', function () {
    return "<h1>Успех!</h1><p>Данные сохранены.</p><p><a href='/form'>Вернуться к форме</a></p>";
});

Route::get('/results', [ResultsController::class, 'create']);

Route::resource('clients', ClientController::class);

Route::post('/clients/{client}/orders', [ClientController::class, 'addOrder'])
    ->name('clients.orders.store');

Route::post('/clients/{client}/comments', [ClientController::class, 'addCommentToClient'])
    ->name('clients.comments.store');

Route::post('/orders/{order}/comments', [ClientController::class, 'addCommentToOrder'])
    ->name('orders.comments.store');

Route::post('/clients/{client}/labels/{label}', [ClientController::class, 'attachLabelToClient'])
    ->name('clients.labels.attach');

Route::post('/orders/{order}/labels/{label}', [ClientController::class, 'attachLabelToOrder'])
    ->name('orders.labels.attach');
