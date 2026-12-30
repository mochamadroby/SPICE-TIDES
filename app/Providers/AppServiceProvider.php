<?php

namespace App\Providers;

use App\Models;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::model('obstacle', Models\Obstacle::class);
        Route::model('island', Models\Island::class);
        Route::model('spice_card', Models\SpiceCard::class);
        Route::model('ship_card', Models\ShipCard::class);
        Route::model('role_card', Models\RoleCard::class);
        Route::model('game_session', Models\GameSession::class);
        Route::model('ar_marker_log', Models\ArMarkerLog::class);
        Route::model('pre_order', Models\PreOrder::class);
        Route::model('score', Models\Score::class);
    }
}