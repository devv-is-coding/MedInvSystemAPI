<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\ReportsController;

Route::controller(AuthController::class)->group(function () {
    Route::post('/register',  'register');
    Route::post('/login', 'login');
});  

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/profile',  'profile');
        Route::post('/logout',  'logout');
        Route::put('/editProfile',  'editProfile');
    });

    $resources = [
        'stocks' => StockController::class,
        'audits' => AuditController::class,
        'batches' => BatchController::class,
    ];

    foreach ($resources as $resource => $controller) {
        Route::apiResource($resource, $controller);
    }

    Route::prefix('reports')->group(function () {
        Route::controller(ReportsController::class)->group(function () {
            Route::get('currentStockByID',  'currentStockByID');
            Route::get('currentTotalStocks', 'currentTotalStocks');
            Route::get('total', 'totalStocks');
            Route::get('daily', 'daily');
            Route::get('monthly', 'monthly');
            Route::get('yearly', 'yearly');
            Route::get('dailyBatchTotal', 'dailyBatchTotal');
            Route::get('dailyAuditTotal', 'dailyAuditTotal');
            Route::get('allCurrentStocksIndex', 'allCurrentStocksIndex');
        });
   
});

    // Route::apiResource('/stocks', StockController::class);
    // Route::apiResource('/batches', BatchController::class)->only('index', 'store');
    // Route::apiResource('/audits', AuditController::class)->only('index', 'store');
});
