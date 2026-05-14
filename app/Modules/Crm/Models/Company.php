<?php

namespace App\Modules\Crm\Models;

use App\Core\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use BelongsToTenant, SoftDeletes;

    protected $table = 'companies';

    protected $guarded = [];

    /**
     * @return MorphMany<Activity, $this>
     */
    public function timeline(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')->latest('occurred_at');
    }

    protected function casts(): array
    {
        return ['data' => 'array'];
    }
}
