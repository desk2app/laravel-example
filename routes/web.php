<?php

use App\Http\Controllers\Desk2AppController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/desk2app/pair', [Desk2AppController::class, 'pair']);
    Route::post('/quotes/{quote}/send', [Desk2AppController::class, 'sendQuote']);
});
Route::post('/desk2app/webhook', [Desk2AppController::class, 'webhook']);
