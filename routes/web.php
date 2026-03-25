<?php

use App\Http\Controllers\ControllerLogin;
use App\Http\Controllers\PixController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PixController::class, 'gerarPix'])->name('index');
