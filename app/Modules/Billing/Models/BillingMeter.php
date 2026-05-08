<?php

namespace App\Modules\Billing\Models;

use Illuminate\Database\Eloquent\Model;

class BillingMeter extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
