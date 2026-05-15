<?php

namespace App\Core\Workflows\Actions;

use App\Core\Webhooks\HmacSigner;
use App\Core\Workflows\WorkflowAction;
use Illuminate\Support\Facades\Http;

class CallWebhookAction implements WorkflowAction
{
    public function __construct(
        private readonly string $url,
        private readonly string $secret,
    ) {}

    /**
     * @param  array<string,mixed>  $context
     */
    public function handle(array $context = []): mixed
    {
        $payload = json_encode($context, JSON_THROW_ON_ERROR);

        return Http::withHeaders([
            'X-Vibesaas-Signature' => app(HmacSigner::class)->sign($payload, $this->secret),
        ])->post($this->url, $context);
    }
}
