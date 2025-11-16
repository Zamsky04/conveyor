<?php

use App\Http\Controllers\PublicConveyorController;
use App\Http\Controllers\PublicPortofolioController;
use App\Http\Controllers\QuoteToWaController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Rute Halaman Utama
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home');

// Rute Conveyor
Route::get('/conveyors', [PublicConveyorController::class, 'index'])->name('conveyors.index');
Route::get('/conveyors/{slug}', [PublicConveyorController::class, 'show'])->name('conveyors.show');

// Rute Portofolio
Route::get('/portfolios', [PublicPortofolioController::class, 'index'])->name('portfolios.index');
Route::get('/portfolios/{slug}', [PublicPortofolioController::class, 'show'])->name('portfolios.show');

// Rute Penawaran WA
Route::post('/quote/wa', [QuoteToWaController::class, 'send'])
    ->name('quote.wa')
    ->middleware('throttle:10,1');

require __DIR__.'/auth.php';
