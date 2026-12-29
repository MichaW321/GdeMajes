<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;

Route::get('/', HomeController::class)->name('home');
Route::post('/location', LocationController::class)->middleware('throttle:10,1');
