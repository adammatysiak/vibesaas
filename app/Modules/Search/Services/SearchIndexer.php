<?php

namespace App\Modules\Search\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\CustomFields\Services\CustomFieldManager;
use App\Modules\Search\Models\EmbeddedDocument;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Ai\Embeddings;

class SearchIndexer
{
    public function __construct(private readonly CustomFieldManager $customFields) {}

    /**
     * @param  array<string,mixed>  $metadata
     */
    public function index(Model $model, string $content, array $metadata = [], bool $generateEmbedding = false): EmbeddedDocument
    {
        $entity = $model->getTable();
        $customFields = $this->normalizeAssociativeArray(data_get((array) $model->getAttribute('data'), 'custom_fields', []));
        $validatedCustomFields = $this->customFields->validate($entity, $customFields);
        $indexedCustomFields = $this->customFields->indexedPayload($entity, $validatedCustomFields);
        $sourceKey = $model->getKey();
        $sourceId = is_string($sourceKey) || is_int($sourceKey) ? (string) $sourceKey : null;

        $content = trim($content."\n".$this->customFieldContext($indexedCustomFields));

        $document = $this->indexDocument(
            sourceType: $model::class,
            sourceId: $sourceId,
            content: $content,
            metadata: array_merge($metadata, [
                'entity' => $entity,
                'custom_fields' => $indexedCustomFields,
            ]),
            generateEmbedding: $generateEmbedding,
        );

        return $document;
    }

    /**
     * @param  array<string,mixed>  $metadata
     */
    public function indexDocument(
        string $sourceType,
        ?string $sourceId,
        string $content,
        array $metadata = [],
        bool $generateEmbedding = false,
    ): EmbeddedDocument {
        $document = EmbeddedDocument::query()->updateOrCreate(
            [
                'tenant_id' => app(TenantContext::class)->require()->getKey(),
                'source_type' => $sourceType,
                'source_id' => $sourceId,
            ],
            [
                'content' => $content,
                'metadata' => $metadata,
            ]
        );

        if ($generateEmbedding) {
            $this->updateEmbedding($document, $content);
        }

        $this->syncScoutIndex($document);

        return $document->fresh() ?? $document;
    }

    /**
     * @return EloquentCollection<int, EmbeddedDocument>
     */
    public function search(string $query, int $limit = 10): EloquentCollection
    {
        $tenantId = app(TenantContext::class)->id();

        if (config('scout.driver') !== null) {
            try {
                $scout = EmbeddedDocument::search($query);

                if ($tenantId !== null) {
                    $scout->where('tenant_id', $tenantId);
                }

                return $scout->take($limit)->get();
            } catch (\Throwable) {
                // Fall back to SQL search when Scout is unavailable in local/testing.
            }
        }

        return EmbeddedDocument::query()
            ->when($tenantId !== null, fn ($builder) => $builder->where('tenant_id', $tenantId))
            ->where('content', 'like', '%'.$query.'%')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array<string,mixed>  $fields
     */
    private function customFieldContext(array $fields): string
    {
        if ($fields === []) {
            return '';
        }

        $lines = collect($fields)
            ->map(fn (mixed $value, string $key): string => "{$key}: ".(is_scalar($value) ? (string) $value : json_encode($value)))
            ->implode("\n");

        return "Custom fields:\n{$lines}";
    }

    private function updateEmbedding(EmbeddedDocument $document, string $content): void
    {
        if (! Schema::hasColumn($document->getTable(), 'embedding')) {
            return;
        }

        $embedding = Embeddings::for([$content])->dimensions(1536)->generate()->first();

        DB::table($document->getTable())
            ->where('id', $document->getKey())
            ->update([
                'embedding' => $this->asVectorLiteral($embedding),
                'updated_at' => now(),
            ]);
    }

    /**
     * @param  array<array-key,float|int>  $embedding
     */
    private function asVectorLiteral(array $embedding): string
    {
        return '['.collect($embedding)->map(fn (mixed $value): string => (string) ((float) $value))->implode(',').']';
    }

    /**
     * @return array<string,mixed>
     */
    private function normalizeAssociativeArray(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $normalized = [];
        foreach ($value as $key => $item) {
            if (! is_string($key)) {
                continue;
            }

            $normalized[$key] = $item;
        }

        return $normalized;
    }

    private function syncScoutIndex(EmbeddedDocument $document): void
    {
        if (config('scout.driver') === null) {
            return;
        }

        try {
            $document->searchable();
        } catch (\Throwable) {
            // Ignore local indexing failures when Meilisearch is not running.
        }
    }
}
