<?php

namespace App\Modules\Shipping\Services;

class EasyPostCarrierAdapter implements CarrierAdapter
{
    public function quote(array $shipment): array
    {
        return [
            'carrier' => 'easypost',
            'service' => $shipment['service'] ?? 'priority',
            'amount' => (float) ($shipment['weight_kg'] ?? 1) * 1.8 + 4,
            'currency' => $shipment['currency'] ?? 'USD',
        ];
    }

    public function label(array $shipment): array
    {
        return [
            'carrier' => 'easypost',
            'tracking_number' => 'EP-'.now()->format('YmdHis'),
            'label_url' => null,
            'payload' => $shipment,
        ];
    }
}
