<?php

namespace App\Modules\CustomFields\Http\Controllers;

use App\Modules\CustomFields\Models\CustomFieldDefinition;
use App\Modules\CustomFields\Services\CustomFieldManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomFieldDefinitionController
{
    public function index(Request $request, CustomFieldManager $fields): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('customfields.view') || $user->can('customfields.manage'), 403);

        $payload = $request->validate([
            'entity' => ['nullable', 'string', 'max:120'],
            'active_only' => ['nullable', 'boolean'],
        ]);

        $definitions = isset($payload['entity'])
            ? $fields->definitionsFor($payload['entity'], $payload['active_only'] ?? true)
            : CustomFieldDefinition::query()->orderBy('name')->get();

        return response()->json([
            'data' => $definitions->map(fn ($definition): array => $this->transform($definition))->all(),
        ]);
    }

    public function store(Request $request, CustomFieldManager $fields): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('customfields.manage'), 403);

        $payload = $request->validate([
            'entity' => ['required', 'string', 'max:120'],
            'key' => ['required', 'string', 'max:120'],
            'type' => ['nullable', 'string', 'max:40'],
            'rules' => ['nullable', 'array'],
            'rules.*' => ['string', 'max:255'],
            'indexed' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
        ]);

        $definition = $fields->define(
            entity: $payload['entity'],
            key: $payload['key'],
            type: $payload['type'] ?? 'string',
            rules: $payload['rules'] ?? [],
            indexed: (bool) ($payload['indexed'] ?? false),
            active: (bool) ($payload['active'] ?? true),
        );

        return response()->json(['data' => $this->transform($definition)], 201);
    }

    public function validatePayload(Request $request, CustomFieldManager $fields): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('customfields.view') || $user->can('customfields.manage'), 403);

        $payload = $request->validate([
            'entity' => ['required', 'string', 'max:120'],
            'fields' => ['nullable', 'array'],
        ]);

        $validated = $fields->validate($payload['entity'], $payload['fields'] ?? []);

        return response()->json([
            'entity' => $payload['entity'],
            'validated' => $validated,
            'indexed' => $fields->indexedPayload($payload['entity'], $validated),
        ]);
    }

    /**
     * @return array<string,mixed>
     */
    private function transform(CustomFieldDefinition $definition): array
    {
        $data = (array) $definition->getAttribute('data');
        $name = $definition->getAttribute('name');
        $status = $definition->getAttribute('status');

        return [
            'id' => $definition->getKey(),
            'name' => is_string($name) ? $name : '',
            'status' => is_string($status) ? $status : '',
            'entity' => data_get($data, 'entity'),
            'key' => data_get($data, 'key'),
            'type' => data_get($data, 'type'),
            'rules' => data_get($data, 'rules', []),
            'indexed' => (bool) data_get($data, 'indexed', false),
        ];
    }
}
