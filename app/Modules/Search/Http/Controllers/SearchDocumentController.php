<?php

namespace App\Modules\Search\Http\Controllers;

use App\Modules\Search\Models\EmbeddedDocument;
use App\Modules\Search\Services\SearchIndexer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchDocumentController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('search.view') || $user->can('search.manage'), 403);

        $payload = $request->validate([
            'query' => ['nullable', 'string', 'max:200'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        if (! empty($payload['query'])) {
            $documents = app(SearchIndexer::class)->search($payload['query'], (int) ($payload['limit'] ?? 25));
        } else {
            $documents = EmbeddedDocument::query()
                ->latest()
                ->limit((int) ($payload['limit'] ?? 25))
                ->get();
        }

        return response()->json([
            'data' => $documents->map(fn (EmbeddedDocument $document): array => $this->transform($document)),
        ]);
    }

    public function store(Request $request, SearchIndexer $indexer): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('search.manage'), 403);

        $payload = $request->validate([
            'source_type' => ['required', 'string', 'max:255'],
            'source_id' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'metadata' => ['nullable', 'array'],
            'generate_embedding' => ['nullable', 'boolean'],
        ]);

        $document = $indexer->indexDocument(
            sourceType: $payload['source_type'],
            sourceId: $payload['source_id'] ?? null,
            content: $payload['content'],
            metadata: $payload['metadata'] ?? [],
            generateEmbedding: (bool) ($payload['generate_embedding'] ?? false),
        );

        return response()->json(['data' => $this->transform($document)], 201);
    }

    /**
     * @return array<string,mixed>
     */
    private function transform(EmbeddedDocument $document): array
    {
        return [
            'id' => $document->getKey(),
            'tenant_id' => $document->tenant_id,
            'source_type' => $document->source_type,
            'source_id' => $document->source_id,
            'content' => $document->content,
            'metadata' => $document->metadata,
            'created_at' => $document->created_at?->toISOString(),
            'updated_at' => $document->updated_at?->toISOString(),
        ];
    }
}
