<?php

use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\FotoController;
use App\Http\Controllers\Api\HeaderController;
use App\Http\Controllers\Api\QuemSomosController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/header', [HeaderController::class, 'index']);
Route::post('/header', [HeaderController::class, 'store']);

Route::get('/banner', [BannerController::class, 'index']);
Route::post('/banner', [BannerController::class, 'store']);

Route::get('/quem-somos', [QuemSomosController::class, 'index']);
Route::post('/quem-somos', [QuemSomosController::class, 'store']);


Route::get('/fotos', [FotoController::class, 'index']);
Route::post('/fotos', [FotoController::class, 'store']);