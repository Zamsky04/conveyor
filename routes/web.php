<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ConveyorController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicConveyorController;
use App\Http\Controllers\PublicPortofolioController;
use App\Http\Controllers\QuoteToWaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/conveyor-detail/{slug}', [PublicConveyorController::class, 'detail'])->name('conveyor.detail');
Route::get('/conveyor', [PublicConveyorController::class, 'index'])->name('conveyor.index');
Route::get('/portofolio', [PublicPortofolioController::class, 'index'])->name('portofolio.index');
Route::get('/portofolio-detail/{id}', [PublicPortofolioController::class, 'show'])->name('portofolio.show');
Route::post('/quote/wa', [QuoteToWaController::class, 'send'])
    ->name('quote.wa')
    ->middleware('throttle:10,1'); // max 10 kali/menit per IP

// Authentication routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('logout', [AuthController::class, 'logout'])->name('dashboard.logout');
Route::post('logout', [AuthController::class, 'logout'])->name('web.logout');

Route::middleware('auth')->group(function () {
    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('conveyors', ConveyorController::class);
    Route::resource('portofolios', PortofolioController::class);

    // Bulk actions
    Route::post('/bulk/update-status', [ConveyorController::class, 'bulkUpdateStatus'])->name('bulk.update-status');
});

// API Routes for Conveyor
Route::prefix('api/conveyors')->name('api.conveyors.')->group(function () {
    Route::get('/', [ConveyorController::class, 'api'])->name('index');
    Route::get('/types', function() {
        return response()->json([
            'status' => 'success',
            'data' => \App\Models\Conveyor::getConveyorTypes()
        ]);
    })->name('types');

    Route::get('/locations', function() {
        return response()->json([
            'status' => 'success',
            'data' => \App\Models\Conveyor::getCommonLocations()
        ]);
    })->name('locations');

    Route::get('/statistics', function() {
        return response()->json([
            'status' => 'success',
            'data' => \App\Helpers\ConveyorHelper::getStatistics()
        ]);
    })->name('statistics');
});
