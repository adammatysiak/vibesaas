<?php

namespace App\Modules\AiHub\Http\Controllers;

use App\Modules\AiHub\Models\MutationApproval;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MutationApprovalController
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.view') || $user->can('aihub.manage'), 403);

        $payload = $request->validate([
            'status' => ['nullable', 'string', 'max:40'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $approvals = MutationApproval::query()
            ->when(isset($payload['status']), fn ($query) => $query->where('status', $payload['status']))
            ->latest()
            ->limit((int) ($payload['limit'] ?? 50))
            ->get();

        return response()->json([
            'data' => $approvals->map(fn (MutationApproval $approval): array => $this->transform($approval)),
        ]);
    }

    public function approve(Request $request, MutationApproval $approval): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.manage'), 403);

        $approval->forceFill([
            'status' => 'approved',
            'approved_at' => now(),
        ])->save();

        return response()->json(['data' => $this->transform($approval)]);
    }

    public function reject(Request $request, MutationApproval $approval): JsonResponse
    {
        $user = $request->user();

        abort_if($user === null, 401);
        abort_unless($user->can('aihub.manage'), 403);

        $approval->forceFill([
            'status' => 'rejected',
            'approved_at' => null,
        ])->save();

        return response()->json(['data' => $this->transform($approval)]);
    }

    /**
     * @return array<string,mixed>
     */
    private function transform(MutationApproval $approval): array
    {
        $approvedAt = $approval->getAttribute('approved_at');
        $createdAt = $approval->getAttribute('created_at');

        return [
            'id' => $approval->getKey(),
            'tenant_id' => $approval->tenant_id,
            'user_id' => $approval->user_id,
            'tool' => $approval->tool,
            'arguments' => $approval->arguments,
            'status' => $approval->status,
            'approved_at' => $approvedAt instanceof \DateTimeInterface ? $approvedAt->format(DATE_ATOM) : null,
            'created_at' => $createdAt instanceof \DateTimeInterface ? $createdAt->format(DATE_ATOM) : null,
        ];
    }
}
