<?php

namespace App\Modules\Notifications\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\Notifications\Models\NotificationRoute;

class NotificationRouter
{
    /**
     * @return list<array<string,mixed>>
     */
    public function routesFor(string $event, ?string $channel = null): array
    {
        $routes = NotificationRoute::query()
            ->where('tenant_id', app(TenantContext::class)->id())
            ->whereIn('status', [$event, 'all'])
            ->get()
            ->all();

        if ($channel === null) {
            return array_values(array_map(
                fn (NotificationRoute $route): array => (array) $route->getAttribute('data'),
                $routes
            ));
        }

        return array_values(collect($routes)
            ->filter(function (NotificationRoute $route) use ($channel): bool {
                $channels = data_get($route->getAttribute('data'), 'channels', []);
                if (! is_array($channels)) {
                    return false;
                }

                return in_array($channel, $channels, true);
            })
            ->map(fn (NotificationRoute $route): array => (array) $route->getAttribute('data'))
            ->values()
            ->all());
    }

    /**
     * @return list<string>
     */
    public function channelsFor(string $event): array
    {
        return array_values(collect($this->routesFor($event))
            ->flatMap(function (array $route): array {
                $channels = data_get($route, 'channels', []);

                return is_array($channels) ? $channels : [];
            })
            ->filter(fn (mixed $channel): bool => is_string($channel) && $channel !== '')
            ->unique()
            ->values()
            ->all());
    }
}
