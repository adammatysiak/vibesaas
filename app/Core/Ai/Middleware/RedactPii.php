<?php

namespace App\Core\Ai\Middleware;

use Closure;
use Laravel\Ai\Prompts\AgentPrompt;

class RedactPii
{
    private const EMAIL = '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i';

    private const PHONE = '/(?:\+?\d[\d\-\s().]{7,}\d)/';

    private const CREDIT_CARD = '/\b(?:\d[ \-]*?){13,19}\b/';

    public function handle(mixed $prompt, Closure $next): mixed
    {
        if ($prompt instanceof AgentPrompt) {
            $redacted = $this->redact($prompt->prompt);
            if ($redacted !== $prompt->prompt) {
                $prompt = $prompt->revise($redacted);
            }
        }

        return $next($prompt);
    }

    private function redact(string $text): string
    {
        $text = preg_replace(self::EMAIL, '[REDACTED_EMAIL]', $text) ?? $text;
        $text = preg_replace(self::CREDIT_CARD, '[REDACTED_CARD]', $text) ?? $text;
        $text = preg_replace(self::PHONE, '[REDACTED_PHONE]', $text) ?? $text;

        return $text;
    }
}
