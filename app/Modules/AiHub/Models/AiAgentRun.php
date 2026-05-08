<?php

namespace App\Modules\AiHub\Models;

use Illuminate\Database\Eloquent\Model;

class AiAgentRun extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['input' => 'array', 'output' => 'array'];
    }
}
