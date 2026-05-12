<?php

namespace App\Modules\AiHub\Ai\Agents;

use App\Core\Ai\BaseTenantAgent;
use App\Core\Tenancy\TenantContext;
use App\Modules\Search\Models\EmbeddedDocument;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Tools\SimilaritySearch;

class TenantAssistantAgent extends BaseTenantAgent implements Agent, HasTools
{
    public function instructions(): string
    {
        return <<<'PROMPT'
You are the tenant assistant for vibesaas operators.

Use retrieved tenant documents when available, answer concisely, and never fabricate records.
If a request would mutate data, explain that an approval flow may be required.
PROMPT;
    }

    public function permission(): ?string
    {
        return 'aihub.view';
    }

    public function tools(): iterable
    {
        return [
            SimilaritySearch::usingModel(
                EmbeddedDocument::class,
                'embedding',
                minSimilarity: 0.55,
                limit: 8,
                query: function ($query) {
                    $tenantId = app(TenantContext::class)->id();

                    if ($tenantId !== null) {
                        $query->where('tenant_id', $tenantId);
                    }

                    return $query;
                }
            )->withDescription('Search tenant indexed documents and custom-field context.'),
        ];
    }
}

