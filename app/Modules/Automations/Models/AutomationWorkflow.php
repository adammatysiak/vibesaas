<?php

namespace App\Modules\Automations\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AutomationWorkflow extends Model
{
    use BelongsToTenant;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'definition' => 'array',
            'enabled' => 'boolean',
            'last_ran_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $workflow): void {
            $workflow->setAttribute(
                'definition',
                self::normalizeDefinition((array) $workflow->getAttribute('definition'))
            );
        });
    }

    /**
     * @param array<array-key,mixed> $definition
     * @return array<array-key,mixed>
     */
    public static function normalizeDefinition(array $definition): array
    {
        $definition['conditions'] = collect((array) ($definition['conditions'] ?? []))
            ->map(function ($condition): ?array {
                if (! is_array($condition)) {
                    return null;
                }

                [$path, $operator, $value] = array_pad($condition, 3, null);
                if (! is_string($path) || $path === '' || ! is_string($operator) || $operator === '') {
                    return null;
                }

                return [$path, $operator, $value];
            })
            ->filter()
            ->values()
            ->all();

        $actions = collect((array) ($definition['actions'] ?? []))
            ->filter(fn ($action): bool => is_array($action) && is_string($action['type'] ?? null))
            ->values()
            ->all();

        if ($actions === []) {
            $agent = $definition['agent'] ?? null;

            if (is_string($agent) && $agent !== '') {
                $prompt = $definition['prompt'] ?? null;

                $actions[] = [
                    'type' => 'agent',
                    'agent' => $agent,
                    'prompt' => is_string($prompt) && $prompt !== '' ? $prompt : 'Automation context: {{ context_json }}',
                    'queued' => (bool) ($definition['queued'] ?? true),
                ];
            }
        }

        $definition['actions'] = $actions;

        return $definition;
    }

    /**
     * @return array<array-key,mixed>
     */
    public function normalizedDefinition(): array
    {
        return self::normalizeDefinition((array) $this->definition);
    }

    /**
     * @return HasMany<\App\Modules\AiHub\Models\AiAgentRun, $this>
     */
    public function runs(): HasMany
    {
        return $this->hasMany(\App\Modules\AiHub\Models\AiAgentRun::class, 'automation_workflow_id');
    }
}
