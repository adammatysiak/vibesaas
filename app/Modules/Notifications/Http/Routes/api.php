<?php

use App\Modules\Notifications\Services\NotificationRouter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/notifications')->group(function (): void {
    Route::post('/routes/match', function (Request $request, NotificationRouter $router) {
        $payload = $request->validate([
            'event' => ['required', 'string', 'max:150'],
            'channel' => ['nullable', 'string', 'max:40'],
        ]);

        return response()->json([
            'routes' => $router->routesFor($payload['event'], $payload['channel'] ?? null),
            'channels' => $router->channelsFor($payload['event']),
        ]);
    })->name('api.notifications.routes.match');
});
