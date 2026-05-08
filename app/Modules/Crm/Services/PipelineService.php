<?php

namespace App\Modules\Crm\Services;

use App\Modules\Crm\Models\Deal;

class PipelineService
{
    public function move(Deal $deal, string $stage): Deal
    {
        $data = $deal->data ?? [];
        $data['stage'] = $stage;
        $deal->update(['data' => $data, 'status' => $stage]);

        return $deal;
    }
}
