<?php

use App\Core\I18n\LocaleResolver;
use App\Core\Tenancy\TenantContext;
use App\Modules\I18n\Models\TranslationReview;
use App\Modules\I18n\Services\TranslationReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$resolveLocales = static function (): array {
    $configured = config('vibesaas.locales', ['en']);
    if (! is_array($configured)) {
        return ['en'];
    }

    $locales = array_values(array_filter($configured, fn (mixed $locale): bool => is_string($locale) && $locale !== ''));

    return $locales !== [] ? $locales : ['en'];
};

Route::middleware('auth:sanctum')->prefix('api/i18n')->group(function () use ($resolveLocales): void {
    Route::get('/context', function (Request $request, TenantContext $tenants, LocaleResolver $locales) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.view') || $user->can('i18n.manage'), 403);

        $tenant = $tenants->get();

        return response()->json([
            'available_locales' => config('vibesaas.locales', ['en']),
            'resolved_locale' => $locales->resolve($request),
            'user_locale' => $user->locale,
            'tenant_locale' => $tenant?->default_locale,
        ]);
    })->name('api.i18n.context');

    Route::patch('/me/locale', function (Request $request) use ($resolveLocales) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.view') || $user->can('i18n.manage'), 403);

        $allowedLocales = $resolveLocales();
        $payload = $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', $allowedLocales)],
        ]);

        $user->forceFill(['locale' => $payload['locale']])->save();
        $freshUser = $user->fresh() ?? $user;

        return response()->json(['data' => ['locale' => $freshUser->locale]]);
    })->name('api.i18n.me.locale.update');

    Route::patch('/tenant/locale', function (Request $request, TenantContext $tenants) use ($resolveLocales) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.manage') || $user->can('i18n.translate'), 403);

        $allowedLocales = $resolveLocales();
        $payload = $request->validate([
            'locale' => ['required', 'string', 'in:'.implode(',', $allowedLocales)],
        ]);

        $tenant = $tenants->require();
        $tenant->forceFill(['default_locale' => $payload['locale']])->save();
        $freshTenant = $tenant->fresh() ?? $tenant;

        return response()->json(['data' => ['default_locale' => $freshTenant->default_locale]]);
    })->name('api.i18n.tenant.locale.update');

    Route::get('/translation-reviews', function (Request $request) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.view') || $user->can('i18n.manage'), 403);

        return TranslationReview::query()->latest('id')->paginate(25);
    })->name('api.i18n.translation-reviews.index');

    Route::post('/translation-reviews', function (Request $request, TranslationReviewService $reviews) use ($resolveLocales) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.manage') || $user->can('i18n.translate'), 403);

        $allowedLocales = $resolveLocales();
        $payload = $request->validate([
            'source_locale' => ['nullable', 'string', 'in:'.implode(',', $allowedLocales)],
            'target_locales' => ['required', 'array', 'min:1'],
            'target_locales.*' => ['required', 'string', 'in:'.implode(',', $allowedLocales)],
            'keys' => ['required', 'array', 'min:1'],
            'keys.*' => ['required', 'string'],
        ]);

        $review = $reviews->draft(
            user: $user,
            sourceLocale: $payload['source_locale'] ?? config('vibesaas.default_locale', 'en'),
            keys: $payload['keys'],
            targetLocales: array_values(array_unique($payload['target_locales'])),
        );

        return response()->json(['data' => $review], 201);
    })->name('api.i18n.translation-reviews.store');

    Route::patch('/translation-reviews/{review}/approve', function (Request $request, TranslationReview $review, TranslationReviewService $reviews) {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('i18n.manage'), 403);

        $approved = $reviews->approve($review, $user);

        return response()->json(['data' => $approved]);
    })->name('api.i18n.translation-reviews.approve');
});
