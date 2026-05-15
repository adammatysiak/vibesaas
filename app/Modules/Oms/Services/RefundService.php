<?php

namespace App\Modules\Oms\Services;

use App\Modules\Oms\Models\Order;
use App\Modules\Oms\Models\OrderPayment;
use App\Modules\Oms\Models\OrderRefund;
use Illuminate\Support\Facades\DB;

class RefundService
{
    /**
     * @param  array<string,mixed>  $data
     */
    public function issue(Order $order, float $amount, ?OrderPayment $payment = null, array $data = []): OrderRefund
    {
        return DB::transaction(function () use ($order, $amount, $payment, $data): OrderRefund {
            $refund = OrderRefund::query()->create([
                'order_id' => $order->getKey(),
                'payment_id' => $payment?->getKey(),
                'name' => $data['reference'] ?? null,
                'status' => $data['status'] ?? 'succeeded',
                'amount' => $amount,
                'currency' => $data['currency'] ?? 'USD',
                'refunded_at' => $data['refunded_at'] ?? now(),
                'data' => $data,
            ]);

            $dataBag = $order->data ?? [];
            $dataBag['refunded_total'] = (float) ($dataBag['refunded_total'] ?? 0) + $amount;

            $orderTotal = (float) ($dataBag['total'] ?? $amount);
            $order->update([
                'status' => $dataBag['refunded_total'] >= $orderTotal ? 'refunded' : 'partially_refunded',
                'data' => $dataBag,
            ]);

            return $refund;
        });
    }
}
