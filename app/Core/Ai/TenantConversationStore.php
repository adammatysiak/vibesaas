<?php

namespace App\Core\Ai;

use App\Core\Tenancy\TenantContext;
use Illuminate\Support\Collection;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Storage\DatabaseConversationStore;

class TenantConversationStore extends DatabaseConversationStore
{
    public function __construct(
        ?string $connection,
        private readonly TenantContext $tenantContext,
    ) {
        parent::__construct($connection);
    }

    public function latestConversationId(string|int $userId): ?string
    {
        $query = $this->table('agent_conversations')
            ->where('user_id', $userId)
            ->orderBy('updated_at', 'desc');

        if ($tenantId = $this->tenantContext->id()) {
            $query->where('tenant_id', $tenantId);
        }

        return $query->first()?->id;
    }

    public function storeConversation(string|int|null $userId, string $title): string
    {
        $conversationId = parent::storeConversation($userId, $title);
        $this->stampTenant('agent_conversations', $conversationId);

        return $conversationId;
    }

    public function storeUserMessage(string $conversationId, string|int|null $userId, AgentPrompt $prompt): string
    {
        $messageId = parent::storeUserMessage($conversationId, $userId, $prompt);
        $this->stampTenant('agent_conversation_messages', $messageId);

        return $messageId;
    }

    public function storeAssistantMessage(string $conversationId, string|int|null $userId, AgentPrompt $prompt, AgentResponse $response): string
    {
        $messageId = parent::storeAssistantMessage($conversationId, $userId, $prompt, $response);
        $this->stampTenant('agent_conversation_messages', $messageId);

        return $messageId;
    }

    public function getLatestConversationMessages(string $conversationId, int $limit): Collection
    {
        if ($tenantId = $this->tenantContext->id()) {
            $allowed = $this->table('agent_conversations')
                ->where('id', $conversationId)
                ->where('tenant_id', $tenantId)
                ->exists();

            if (! $allowed) {
                return collect();
            }
        }

        return parent::getLatestConversationMessages($conversationId, $limit);
    }

    private function stampTenant(string $table, string $id): void
    {
        $tenantId = $this->tenantContext->id();
        if (! $tenantId) {
            return;
        }

        $this->table($table)->where('id', $id)->update(['tenant_id' => $tenantId]);
    }
}

