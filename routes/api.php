<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\settings\LinkedinController;
use App\Http\Controllers\settings\TiktokController;
use App\Http\Controllers\ClientsController;
use App\Http\Controllers\VideosController;

Route::post('/linked/token', [LinkedinController::class, 'access_token']);
Route::post('/user/store', [ClientsController::class, 'store']);
Route::post('/tiktok/token', [TiktokController::class, 'access_token']);
Route::post('/clients', [ClientsController::class, 'index']);
Route::get('/clients/all', [ClientsController::class, 'allClients']);
Route::post('/videos', [VideosController::class, 'index']);
Route::post('/videos/publish', [VideosController::class, 'publishVideo']);
Route::post('/videos/gen_dpp', [VideosController::class, 'generateDPP']);