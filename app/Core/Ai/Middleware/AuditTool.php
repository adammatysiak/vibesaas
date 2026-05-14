<?php

namespace App\Core\Ai\Middleware;

use App\Core\Audit\ActivityLogger;
use App\Core\Observability\SentryContext;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\TextResponse;

class AuditTool
{
    public function handle(mixed $prompt, Closure $next): mixed
    {
        $context = $prompt instanceof AgentPrompt ? [
            'agent' => $prompt->agent::class,
            'model' => $prompt->model,
        ] : ['type' => get_debug_type($prompt)];

        app(ActivityLogger::class)->log('ai.prompt.started', $context);
        app(SentryContext::class)->breadcrumb('ai.prompt', 'Prompt started', $context);

        $response = $next($prompt);

        $result = $context;
        if ($response instanceof TextResponse) {
            $result['response_chars'] = mb_strlen($response->text);
            $result['input_tokens'] = $response->usage->inputTokens ?? null;
            $result['output_tokens'] = $response->usage->outputTokens ?? null;
            $result['tool_calls'] = $response->toolCalls->pluck('name')->values()->all();
        }
        app(ActivityLogger::class)->log('ai.prompt.completed', $result);
        app(SentryContext::class)->breadcrumb('ai.prompt', 'Prompt completed', $result);

        return $response;
    }
}
