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

            $registry->register('webhook', fn (array $action) => new CallWebhookAction(
                (string) ($action['url'] ?? ''),
                (string) ($action['secret'] ?? ''),
            ));

            $registry->register('agent', function (array $action) use ($app) {
                $class = (string) ($action['agent'] ?? '');
                /** @var Agent $agent */
                $agent = $app->make($class);

                return new PromptAgentAction(
                    $agent,
                    (string) ($action['prompt'] ?? ''),
                    (bool) ($action['queued'] ?? true),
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
