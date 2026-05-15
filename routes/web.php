<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\settings\LinkedinController;
use App\Http\Controllers\settings\TiktokController;

Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/clients', [HomeController::class, 'clients'])->name('clients');
Route::get('/clients/add', [HomeController::class, 'addClient'])->name('clients.add');
Route::get('/linkedin/auth', [LinkedinController::class, 'setting'])->name('linkedin.auth');
Route::get('/tiktok/auth', [TiktokController::class, 'setting'])->name('tiktok.auth');
