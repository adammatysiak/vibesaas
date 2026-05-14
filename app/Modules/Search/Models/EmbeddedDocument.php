<?php

namespace App\Modules\Search\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class EmbeddedDocument extends Model
{
    use BelongsToTenant;
    use Searchable;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    /**
     * @return array<string,mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'source_type' => $this->source_type,
            'source_id' => $this->source_id,
            'content' => $this->content,
            'metadata' => $this->metadata,
        ];
    }
}
