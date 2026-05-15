<?php

namespace App\Core\Events;

use App\Core\Events\Listeners\DispatchWebhooksForOutboxEvent;
use App\Core\Events\Listeners\TriggerWorkflowsForOutboxEvent;
use App\Core\Workflows\ActionRegistry;
use App\Core\Workflows\Actions\CallWebhookAction;
use App\Core\Workflows\Actions\PromptAgentAction;
use App\Core\Workflows\ConditionEvaluator;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\ServiceProvider;
use Laravel\Ai\Contracts\Agent;

class CoreEventsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ConditionEvaluator::class);
        $this->app->singleton(ActionRegistry::class, function ($app) {
            $registry = new ActionRegistry;

            $registry->register('webhook', function (array $action): CallWebhookAction {
                $url = $action['url'] ?? '';
                $secret = $action['secret'] ?? '';

                return new CallWebhookAction(
                    is_string($url) ? $url : '',
                    is_string($secret) ? $secret : '',
                );
            });

            $registry->register('agent', function (array $action) use ($app) {
                $class = $action['agent'] ?? '';
                $prompt = $action['prompt'] ?? '';
                $queued = $action['queued'] ?? true;
                /** @var Agent $agent */
                $agent = $app->make(is_string($class) ? $class : '');

                return new PromptAgentAction(
                    $agent,
                    is_string($prompt) ? $prompt : '',
                    is_bool($queued) ? $queued : true,
                );
            });

            return $registry;
        });

        $this->app->singleton(OutboxDispatcher::class);
    }

    public function boot(Dispatcher $events): void
    {
        $events->listen(DomainEventDispatched::class, DispatchWebhooksForOutboxEvent::class);
        $events->listen(DomainEventDispatched::class, TriggerWorkflowsForOutboxEvent::class);
    }
}
