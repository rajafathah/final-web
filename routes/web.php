<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\WatchlistApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Watchlist API (session-authenticated)
    Route::get('/api/watchlist', [WatchlistApiController::class, 'index']);
    Route::post('/api/watchlist', [WatchlistApiController::class, 'store']);
    Route::delete('/api/watchlist', [WatchlistApiController::class, 'destroy']);

    // Dashboard Utama Frontend
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    // Dashboard Admin CRUD & Statistik
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // CRUD Pelabuhan (Ports)
        Route::post('/ports', [AdminDashboardController::class, 'storePort'])->name('ports.store');
        Route::put('/ports/{id}', [AdminDashboardController::class, 'updatePort'])->name('ports.update');
        Route::delete('/ports/{id}', [AdminDashboardController::class, 'deletePort'])->name('ports.destroy');

        // CRUD Artikel (Articles)
        Route::post('/articles', [AdminDashboardController::class, 'storeArticle'])->name('articles.store');
        Route::put('/articles/{id}', [AdminDashboardController::class, 'updateArticle'])->name('articles.update');
        Route::delete('/articles/{id}', [AdminDashboardController::class, 'deleteArticle'])->name('articles.destroy');

        // Clear Visitor Logs
        Route::delete('/visitor-logs/clear', [AdminDashboardController::class, 'clearVisitorLogs'])->name('visitor-logs.clear');
    });
});
