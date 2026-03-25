<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\PixController;


// O Sicoob fará um POST nesta URL quando um Pix for pago
Route::post('/pix/webhook', [PixController::class, 'receberWebhookSicoob']);