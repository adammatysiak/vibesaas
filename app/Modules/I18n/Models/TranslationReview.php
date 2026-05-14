<?php

namespace App\Modules\I18n\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranslationReview extends Model
{
    use BelongsToTenant;

    protected $table = 'i18n_translation_reviews';

    protected $guarded = [];

    /**
     * @return BelongsTo<\App\Models\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    protected function casts(): array
    {
        return [
            'target_locales' => 'array',
            'keys' => 'array',
            'proposals' => 'array',
            'approved_locales' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }
}
