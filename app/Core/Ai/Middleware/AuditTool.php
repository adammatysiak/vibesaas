<?php

namespace App\Core\Ai\Middleware;

use App\Core\Audit\ActivityLogger;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\TextResponse;

class AuditTool
{
    public function handle($prompt, Closure $next)
    {
        $context = $prompt instanceof AgentPrompt ? [
            'agent' => $prompt->agent::class,
            'model' => $prompt->model,
        ] : ['type' => get_debug_type($prompt)];

        app(ActivityLogger::class)->log('ai.prompt.started', $context);

        $response = $next($prompt);

        $result = $context;
        if ($response instanceof TextResponse) {
            $result['response_chars'] = mb_strlen($response->text);
            $result['input_tokens'] = $response->usage->inputTokens ?? null;
            $result['output_tokens'] = $response->usage->outputTokens ?? null;
        }
        app(ActivityLogger::class)->log('ai.prompt.completed', $result);

        return $response;
    }
}
