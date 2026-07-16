<?php

use App\Http\Controllers\Api\CountryApiController;
use App\Http\Controllers\Api\CurrencyApiController;
use App\Http\Controllers\Api\NewsApiController;
use App\Http\Controllers\Api\PortApiController;
use App\Http\Controllers\Api\RiskApiController;
use App\Http\Controllers\Api\WatchlistApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/countries', [CountryApiController::class, 'index']);
Route::get('/countries/{iso_code}', [CountryApiController::class, 'show']);
Route::get('/risk', [RiskApiController::class, 'show']);
Route::get('/ports', [PortApiController::class, 'index']);
Route::get('/news', [NewsApiController::class, 'index']);
Route::get('/currency', [CurrencyApiController::class, 'index']);

// Watchlist API
Route::get('/watchlist', [WatchlistApiController::class, 'index']);
Route::post('/watchlist', [WatchlistApiController::class, 'store']);
