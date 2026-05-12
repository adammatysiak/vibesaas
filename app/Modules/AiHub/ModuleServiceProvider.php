<?php

namespace App\Modules\AiHub;

use App\Core\Modularity\BaseModuleServiceProvider;
use App\Modules\AiHub\Models\AiAgentRun;
use App\Modules\AiHub\Models\MutationApproval;
use App\Modules\AiHub\Models\TenantAiCredential;
use App\Modules\AiHub\Policies\AiAgentRunPolicy;
use App\Modules\AiHub\Policies\MutationApprovalPolicy;
use App\Modules\AiHub\Policies\TenantAiCredentialPolicy;
use Illuminate\Support\Facades\Gate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    public function id(): string
    {
        return 'aihub';
    }

    public function boot(): void
    {
        parent::boot();

        Gate::policy(TenantAiCredential::class, TenantAiCredentialPolicy::class);
        Gate::policy(MutationApproval::class, MutationApprovalPolicy::class);
        Gate::policy(AiAgentRun::class, AiAgentRunPolicy::class);
    }
}
