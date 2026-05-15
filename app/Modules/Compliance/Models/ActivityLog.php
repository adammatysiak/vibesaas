<?php

namespace App\Modules\Compliance\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\MassPrunable;

class ActivityLog extends Model
{
    use BelongsToTenant, MassPrunable;

    protected $table = 'activity_logs';

    protected $guarded = [];

    /**
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        $configuredDays = config('vibesaas.audit_retention_days', 365);
        $days = max(1, is_numeric($configuredDays) ? (int) $configuredDays : 365);

        return static::query()->where('created_at', '<=', now()->subDays($days));
    }

    protected function casts(): array
    {
        return ['data' => 'array', 'features' => 'array', 'properties' => 'array', 'payload' => 'array', 'metadata' => 'array', 'arguments' => 'array'];
    }
}
