<?php

use App\Modules\Helpdesk\Models\Ticket;
use App\Modules\Helpdesk\Services\SlaService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/helpdesk')->group(function (): void {
    Route::get('/tickets', fn () => Ticket::query()->latest('id')->paginate(25))->name('api.helpdesk.tickets.index');

    Route::post('/tickets/{ticket}/sla', function (Request $request, Ticket $ticket, SlaService $slaService) {
        $payload = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'due_in_minutes' => ['required_without:due_at', 'integer', 'min:1'],
            'due_at' => ['required_without:due_in_minutes', 'date'],
        ]);

        $dueAt = isset($payload['due_at'])
            ? Carbon::parse($payload['due_at'])
            : now()->addMinutes((int) $payload['due_in_minutes']);

        $sla = $slaService->assign($ticket, $dueAt, ['name' => $payload['name'] ?? 'default']);

        return response()->json(['data' => $sla], 201);
    })->name('api.helpdesk.sla.store');
});
