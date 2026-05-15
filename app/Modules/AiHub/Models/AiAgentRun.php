<?php

namespace App\Modules\AiHub\Models;

use App\Core\Tenancy\BelongsToTenant;
use App\Modules\Automations\Models\AutomationWorkflow;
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
     * @return BelongsTo<AutomationWorkflow, $this>
     */
    public function automationWorkflow(): BelongsTo
    {
        return $this->belongsTo(AutomationWorkflow::class, 'automation_workflow_id');
    }
}
