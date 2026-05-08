<?php

namespace App\Modules\Search\Services;

use App\Core\Tenancy\TenantContext;
use App\Modules\Search\Models\EmbeddedDocument;
use Illuminate\Database\Eloquent\Model;

class SearchIndexer
{
    public function index(Model $model, string $content, array $metadata = []): EmbeddedDocument
    {
        return EmbeddedDocument::query()->updateOrCreate(
            [
                'tenant_id' => app(TenantContext::class)->require()->getKey(),
                'source_type' => $model::class,
                'source_id' => (string) $model->getKey(),
            ],
            [
                'content' => $content,
                'metadata' => $metadata,
            ]
        );
    }
}
