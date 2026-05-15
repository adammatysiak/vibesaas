<?php

use App\Core\Audit\ActivityLogger;
use App\Core\Compliance\GdprEraser;
use App\Core\Compliance\GdprExporter;
use App\Core\Tenancy\TenantContext;
use App\Models\User;
use App\Modules\Compliance\Models\ActivityLog;
use App\Modules\Compliance\Models\ConsentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/compliance')->group(function (): void {
    Route::post('/consents', function (Request $request) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('compliance.view') || $user->can('compliance.manage'), 403);

        $payload = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'granted' => ['required', 'boolean'],
            'data' => ['nullable', 'array'],
        ]);

        $consent = ConsentLog::query()->create([
            'user_id' => $user->id,
            'category' => $payload['category'],
            'granted' => $payload['granted'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'consented_at' => now(),
            'data' => $payload['data'] ?? [],
        ]);

        return response()->json(['data' => $consent], 201);
    })->name('api.compliance.consents.store');

    Route::patch('/tenant/residency', function (Request $request, TenantContext $tenants) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('compliance.manage'), 403);

        $payload = $request->validate([
            'data_residency' => ['required', 'string', 'max:32'],
        ]);

        $tenant = $tenants->require();
        $tenant->forceFill(['data_residency' => $payload['data_residency']])->save();
        $freshTenant = $tenant->fresh() ?? $tenant;

        return response()->json(['data' => ['data_residency' => $freshTenant->data_residency]]);
    })->name('api.compliance.tenant.residency.update');

    Route::get('/audit/integrity', function (Request $request, TenantContext $tenants, ActivityLogger $audit) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('compliance.view') || $user->can('compliance.manage'), 403);

        return response()->json([
            'tenant_id' => $tenants->id(),
            'broken_row_id' => $audit->verify($tenants->id()),
        ]);
    })->name('api.compliance.audit.integrity');

    Route::post('/audit/prune', function (Request $request) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('compliance.manage'), 403);

        $configuredDays = config('vibesaas.audit_retention_days', 365);
        $days = max(1, is_numeric($configuredDays) ? (int) $configuredDays : 365);
        $deleted = ActivityLog::query()->where('created_at', '<=', now()->subDays($days))->delete();

        return response()->json(['deleted' => $deleted, 'retention_days' => $days]);
    })->name('api.compliance.audit.prune');

    Route::get('/exports/{target}', function (Request $request, User $target, GdprExporter $exporter) {
        $actor = $request->user();

        abort_if($actor === null, 401);
        abort_unless(
            $actor->can('compliance.export')
            || $actor->can('compliance.manage')
            || ((int) $actor->id === (int) $target->id && $actor->can('compliance.view')),
            403,
        );

        return response()->json(['data' => $exporter->export($target)]);
    })->name('api.compliance.exports.show');

    Route::post('/forget/{target}', function (Request $request, User $target, GdprEraser $eraser) {
        $actor = $request->user();

        abort_if($actor === null, 401);
        abort_unless($actor->can('compliance.forget') || $actor->can('compliance.manage'), 403);

        $eraser->erase($target);

        return response()->json(['status' => 'anonymized', 'user_id' => $target->id]);
    })->name('api.compliance.forget');
});
