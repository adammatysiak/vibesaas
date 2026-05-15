<?php

use App\Modules\Crm\Models\Company;
use App\Modules\Crm\Models\Contact;
use App\Modules\Crm\Models\Deal;
use App\Modules\Crm\Models\Pipeline;
use App\Modules\Crm\Services\TimelineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/crm')->group(function (): void {
    Route::get('/contacts', fn () => Contact::query()->latest('id')->paginate(25))->name('api.crm.contacts.index');
    Route::get('/companies', fn () => Company::query()->latest('id')->paginate(25))->name('api.crm.companies.index');
    Route::get('/deals', fn () => Deal::query()->latest('id')->paginate(25))->name('api.crm.deals.index');
    Route::get('/pipelines', fn () => Pipeline::query()->orderBy('position')->get())->name('api.crm.pipelines.index');

    Route::post('/timeline', function (Request $request, TimelineService $timeline) {
        $payload = $request->validate([
            'subject_type' => ['required', 'string', 'in:contact,company,deal'],
            'subject_id' => ['required', 'integer'],
            'type' => ['required', 'string', 'max:120'],
            'data' => ['nullable', 'array'],
        ]);

        $subjectMap = [
            'contact' => Contact::class,
            'company' => Company::class,
            'deal' => Deal::class,
        ];

        $subjectClass = $subjectMap[$payload['subject_type']];
        $subject = $subjectClass::query()->findOrFail((int) $payload['subject_id']);
        $activity = $timeline->record($subject, $payload['type'], $payload['data'] ?? []);

        return response()->json(['data' => $activity], 201);
    })->name('api.crm.timeline.store');
});
