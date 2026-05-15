<?php

namespace App\Modules\Directory\Http\Controllers;

use App\Modules\Directory\Models\Tenant;
use App\Modules\Directory\Services\TenantSwitcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenantController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $tenants = $user->tenants()
            ->select('tenants.id', 'tenants.name', 'tenants.slug')
            ->get()
            ->map(function ($tenant): array {
                $pivot = $tenant->getRelationValue('pivot');
                $name = $tenant->getAttribute('name');
                $slug = $tenant->getAttribute('slug');

                return [
                    'id' => $tenant->getKey(),
                    'name' => is_string($name) ? $name : '',
                    'slug' => is_string($slug) ? $slug : '',
                    'role' => data_get($pivot, 'role'),
                ];
            });

        if ($user->tenant_id !== null && ! $tenants->contains(fn (array $tenant): bool => $tenant['id'] === $user->tenant_id)) {
            $current = Tenant::query()->find($user->tenant_id);

            if ($current !== null) {
                $tenants->prepend([
                    'id' => $current->getKey(),
                    'name' => $current->name,
                    'slug' => $current->slug,
                    'role' => null,
                ]);
            }
        }

        return response()->json(['data' => $tenants->values()->all()]);
    }

    public function switch(Request $request, Tenant $tenant, TenantSwitcher $switcher): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);

        $switcher->switch($user, $tenant);

        return response()->json([
            'status' => 'ok',
            'tenant_id' => $tenant->getKey(),
        ]);
    }
}
