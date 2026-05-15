<?php

namespace App\Modules\Crm\Services;

use App\Modules\Crm\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class TimelineService
{
    /**
     * @return Collection<int, Activity>
     */
    public function recentFor(Model $subject, int $limit = 25): Collection
    {
        return Activity::query()
            ->where('subject_type', $subject::class)
            ->where('subject_id', $subject->getKey())
            ->latest('occurred_at')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array<string,mixed>  $data
     */
    public function record(Model $subject, string $type, array $data = []): Activity
    {
        return Activity::query()->create([
            'subject_type' => $subject::class,
            'subject_id' => $subject->getKey(),
            'name' => $type,
            'status' => $data['status'] ?? 'recorded',
            'occurred_at' => $data['occurred_at'] ?? now(),
            'data' => $data,
        ]);
    }
}
