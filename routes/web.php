<?php

use App\Http\Controllers\Admin\AdminDashboardController;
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

// Dashboard Utama Frontend
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Dashboard Admin CRUD & Statistik
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Pelabuhan (Ports)
    Route::post('/ports', [AdminDashboardController::class, 'storePort'])->name('ports.store');
    Route::put('/ports/{id}', [AdminDashboardController::class, 'updatePort'])->name('ports.update');
    Route::delete('/ports/{id}', [AdminDashboardController::class, 'deletePort'])->name('ports.destroy');

    // CRUD Artikel (Articles)
    Route::post('/articles', [AdminDashboardController::class, 'storeArticle'])->name('articles.store');
    Route::put('/articles/{id}', [AdminDashboardController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{id}', [AdminDashboardController::class, 'deleteArticle'])->name('articles.destroy');
});
