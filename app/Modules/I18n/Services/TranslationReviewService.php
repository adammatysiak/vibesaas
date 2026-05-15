<?php

namespace App\Modules\I18n\Services;

use App\Models\User;
use App\Modules\I18n\Ai\Agents\TranslationAgent;
use App\Modules\I18n\Models\TranslationReview;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

class TranslationReviewService
{
    /**
     * @param  array<string,string>  $keys
     * @param  list<string>  $targetLocales
     */
    public function draft(User $user, string $sourceLocale, array $keys, array $targetLocales): TranslationReview
    {
        $agent = app(TranslationAgent::class)->forUser($user);
        $proposals = [];

        foreach ($targetLocales as $targetLocale) {
            $prompt = $this->buildPrompt($sourceLocale, $targetLocale, $keys);
            $response = $agent->prompt($prompt);
            $proposals[$targetLocale] = $this->normalizeProposal($response->text, $keys);
        }

        return TranslationReview::query()->create([
            'user_id' => $user->id,
            'source_locale' => $sourceLocale,
            'target_locales' => $targetLocales,
            'keys' => $keys,
            'proposals' => $proposals,
            'status' => 'pending',
        ]);
    }

    public function approve(TranslationReview $review, ?User $reviewer = null): TranslationReview
    {
        $proposals = $review->proposals ?? [];
        $configuredLangPath = config('vibesaas.lang_path', lang_path());
        $basePath = is_string($configuredLangPath) && $configuredLangPath !== '' ? $configuredLangPath : lang_path();

        foreach ($proposals as $locale => $translations) {
            if (! is_string($locale) || ! is_array($translations)) {
                continue;
            }

            $file = "{$basePath}/{$locale}/app.php";
            $existing = [];
            if (is_file($file)) {
                $loaded = require $file;
                $existing = is_array($loaded) ? $loaded : [];
            }

            foreach ($translations as $key => $value) {
                if (! is_string($key) || ! is_string($value)) {
                    continue;
                }

                Arr::set($existing, $key, $value);
            }

            File::ensureDirectoryExists(dirname($file));
            File::put($file, "<?php\n\nreturn ".var_export($existing, true).";\n");
        }

        $review->forceFill([
            'status' => 'approved',
            'approved_locales' => array_keys($proposals),
            'reviewed_by' => $reviewer?->id,
            'reviewed_at' => now(),
        ])->save();

        return $review->fresh() ?? $review;
    }

    /**
     * @param  array<string,string>  $keys
     */
    private function buildPrompt(string $sourceLocale, string $targetLocale, array $keys): string
    {
        return implode("\n", [
            "Translate these application keys from {$sourceLocale} to {$targetLocale}.",
            'Return strict JSON object only with key => translated value.',
            'Do not include any markdown.',
            json_encode($keys, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
        ]);
    }

    /**
     * @param  array<string,string>  $source
     * @return array<string,string>
     */
    private function normalizeProposal(string $raw, array $source): array
    {
        $decoded = json_decode($raw, true);
        $decoded = is_array($decoded) ? $decoded : [];
        if (isset($decoded['translations']) && is_array($decoded['translations'])) {
            $decoded = collect($decoded['translations'])
                ->filter(fn ($row) => is_array($row) && isset($row['key'], $row['value']))
                ->mapWithKeys(function (array $row): array {
                    $key = $row['key'];
                    $value = $row['value'];
                    if (! is_string($key) || ! is_string($value)) {
                        return [];
                    }

                    return [$key => $value];
                })
                ->all();
        }

        $result = [];
        foreach ($source as $key => $fallback) {
            $candidate = $decoded[$key] ?? $fallback;
            $result[$key] = is_string($candidate) ? $candidate : $fallback;
        }

        return $result;
    }
}
