<?php

namespace App\Modules\Automations\Support;

use App\Modules\Crm\Ai\Agents\DealTaggerAgent;
use App\Modules\Crm\Ai\Agents\ThreadSummarizerAgent;
use App\Modules\Helpdesk\Ai\Agents\ReplyDrafterAgent;
use App\Modules\Helpdesk\Ai\Agents\TicketTriageAgent;

class ReadyAutomations
{
    /**
     * @return array<int, array{name:string,trigger:string,description:string,definition:array<string,mixed>}>
     */
    public static function all(): array
    {
        return [
            [
                'name' => 'Helpdesk Ticket Triage',
                'trigger' => 'ticket.created',
                'description' => 'Auto-categorize and prioritize every newly opened ticket.',
                'definition' => [
                    'agent' => TicketTriageAgent::class,
                    'prompt' => 'Categorize this ticket and assign a severity score (1-5): {{ payload_json }}',
                    'queued' => true,
                    'conditions' => [
                        ['payload.subject', 'exists', true],
                    ],
                ],
            ],
            [
                'name' => 'Helpdesk Auto-Reply Draft',
                'trigger' => 'ticket.message.created',
                'description' => 'Draft a response suggestion whenever a customer adds a new message.',
                'definition' => [
                    'agent' => ReplyDrafterAgent::class,
                    'prompt' => 'Draft a concise support reply for this message thread: {{ payload_json }}',
                    'queued' => true,
                ],
            ],
            [
                'name' => 'Helpdesk Escalation Brief',
                'trigger' => 'ticket.escalated',
                'description' => 'Generate an escalation handoff summary for Tier-2 responders.',
                'definition' => [
                    'agent' => ReplyDrafterAgent::class,
                    'prompt' => 'Write an escalation handoff summary for this ticket payload: {{ payload_json }}',
                    'queued' => true,
                ],
            ],
            [
                'name' => 'CRM Deal Auto-Tagging',
                'trigger' => 'deal.updated',
                'description' => 'Tag deals based on the latest notes, stage, and activity context.',
                'definition' => [
                    'agent' => DealTaggerAgent::class,
                    'prompt' => 'Suggest tags for this deal update payload: {{ payload_json }}',
                    'queued' => true,
                ],
            ],
            [
                'name' => 'CRM Deal Intake Summary',
                'trigger' => 'deal.created',
                'description' => 'Create a short next-steps summary for newly created deals.',
                'definition' => [
                    'agent' => ThreadSummarizerAgent::class,
                    'prompt' => 'Summarize this newly created deal and suggest next actions: {{ payload_json }}',
                    'queued' => true,
                ],
            ],
            [
                'name' => 'CRM Daily Pipeline Digest',
                'trigger' => 'daily',
                'description' => 'Daily scheduled pipeline digest covering stale and high-risk deals.',
                'definition' => [
                    'agent' => ThreadSummarizerAgent::class,
                    'prompt' => 'Build a daily CRM pipeline digest from this context: {{ context_json }}',
                    'queued' => true,
                    'schedule' => [
                        'frequency' => 'daily',
                        'at' => '08:00',
                    ],
                ],
            ],
            [
                'name' => 'Helpdesk Weekly SLA Review',
                'trigger' => 'weekly',
                'description' => 'Weekly backlog and SLA risk summary for support leadership.',
                'definition' => [
                    'agent' => TicketTriageAgent::class,
                    'prompt' => 'Summarize weekly SLA and backlog risk from this support context: {{ context_json }}',
                    'queued' => true,
                    'schedule' => [
                        'frequency' => 'weekly',
                        'weekday' => 1,
                        'at' => '09:00',
                    ],
                ],
            ],
        ];
    }
}
