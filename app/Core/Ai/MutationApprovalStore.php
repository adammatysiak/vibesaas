<?php

namespace App\Core\Ai;

use App\Core\Tenancy\TenantContext;
use App\Modules\AiHub\Models\MutationApproval as MutationApprovalModel;
use Illuminate\Support\Facades\Auth;

class MutationApprovalStore
{
    /**
     * @param  array<string,mixed>  $arguments
     */
    public function stage(string $tool, array $arguments): MutationApprovalModel
    {
        return MutationApprovalModel::query()->create([
            'tenant_id' => app(TenantContext::class)->id(),
            'user_id' => Auth::id(),
            'tool' => $tool,
            'arguments' => $arguments,
            'status' => 'pending',
        ]);
    }
}
