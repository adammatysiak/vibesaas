<?php

namespace App\Modules\AiHub\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiAgentRun extends Model
{
    use BelongsToTenant;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['input' => 'array', 'output' => 'array'];
    }

    /**
     * @return BelongsTo<\App\Modules\Automations\Models\AutomationWorkflow, $this>
     */
    public function automationWorkflow(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Automations\Models\AutomationWorkflow::class, 'automation_workflow_id');
    }
}
