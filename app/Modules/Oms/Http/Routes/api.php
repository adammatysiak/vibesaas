<?php

use App\Modules\Oms\Models\Order;
use App\Modules\Oms\Models\OrderPayment;
use App\Modules\Oms\Services\RefundService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('api/oms')->group(function (): void {
    Route::get('/orders', fn () => Order::query()->latest('id')->paginate(25))->name('api.oms.orders.index');

    Route::post('/orders/{order}/refunds', function (Request $request, Order $order, RefundService $refunds) {
        $payload = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_id' => ['nullable', 'integer'],
            'currency' => ['nullable', 'string', 'size:3'],
            'reference' => ['nullable', 'string', 'max:120'],
        ]);

        $payment = isset($payload['payment_id'])
            ? OrderPayment::query()->where('order_id', $order->id)->findOrFail((int) $payload['payment_id'])
            : null;

        $refund = $refunds->issue($order, (float) $payload['amount'], $payment, $payload);

        return response()->json(['data' => $refund], 201);
    })->name('api.oms.orders.refunds.store');
});
