<?php

use App\Http\Controllers\Api\V1\ArMarkerLogController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\GameSessionController;
use App\Http\Controllers\Api\V1\IslandController;
use App\Http\Controllers\Api\V1\LeaderboardController;
use App\Http\Controllers\Api\V1\RoleCardController;
use App\Http\Controllers\Api\V1\ShipCardController;
use App\Http\Controllers\Api\V1\SpiceCardController;
use App\Models;
use Illuminate\Support\Facades\Route;

Route::model('island', Models\Island::class);
Route::model('spice_card', Models\SpiceCard::class);
Route::model('ship_card', Models\ShipCard::class);
Route::model('role_card', Models\RoleCard::class);
Route::model('game_session', Models\GameSession::class);
Route::model('ar_marker_log', Models\ArMarkerLog::class);

Route::prefix('v1')->name('api.v1.')->group(function () {
    Route::get('leaderboard', LeaderboardController::class)->name('leaderboard');

    Route::middleware('throttle:6,1')->group(function () {
        Route::post('auth/register', [AuthController::class, 'register'])->name('register');
        Route::post('auth/login', [AuthController::class, 'login'])->name('login');
    });

    $catalog = [
        'islands' => IslandController::class,
        'spice-cards' => SpiceCardController::class,
        'ship-cards' => ShipCardController::class,
        'role-cards' => RoleCardController::class,
    ];

    Route::apiResources($catalog, ['only' => ['index', 'show']]);

    Route::post('ar-marker-logs', [ArMarkerLogController::class, 'store'])->middleware('throttle:30,1')->name('ar-marker-logs.store');

    Route::middleware('auth:sanctum')->group(function () use ($catalog) {
        Route::get('auth/me', [AuthController::class, 'me'])->name('me');
        Route::post('auth/logout', [AuthController::class, 'logout'])->name('logout');

        Route::apiResource('game-sessions', GameSessionController::class);
        Route::apiResource('ar-marker-logs', ArMarkerLogController::class)->only(['index', 'show']);

        Route::middleware('admin')->group(function () use ($catalog) {
            Route::apiResources($catalog, ['except' => ['index', 'show']]);
            Route::apiResource('ar-marker-logs', ArMarkerLogController::class)->only(['update', 'destroy']);
        });
    });
});
