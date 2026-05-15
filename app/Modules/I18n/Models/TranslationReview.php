<?php

namespace App\Modules\I18n\Models;

use App\Core\Tenancy\BelongsToTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranslationReview extends Model
{
    use BelongsToTenant;

    protected $table = 'i18n_translation_reviews';

    protected $guarded = [];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
