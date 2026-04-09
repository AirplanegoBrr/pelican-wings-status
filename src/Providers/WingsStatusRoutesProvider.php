<?php

namespace AirplaneGobrr\WingsStatus\Providers;

use AirplaneGobrr\WingsStatus\Http\Controllers\WingsStatusController;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Route;

class WingsStatusRoutesProvider extends RouteServiceProvider
{
    public function boot(): void
    {
        $this->routes(function () {
            Route::prefix('/api/health/wings')
                ->withoutMiddleware(['auth', 'auth:sanctum'])
                ->group(function () {
                    Route::get('/', [WingsStatusController::class, 'index']);
                    Route::get('/{nodeId}', [WingsStatusController::class, 'show']);
                });
        });
    }
}
