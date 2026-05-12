<?php

namespace App\Modules\Shipping\Services;

class ShippoCarrierAdapter implements CarrierAdapter
{
    public function quote(array $shipment): array
    {
        return [
            'carrier' => 'shippo',
            'service' => $shipment['service'] ?? 'ground',
            'amount' => (float) ($shipment['declared_value'] ?? 0) * 0.03 + 5.5,
            'currency' => $shipment['currency'] ?? 'USD',
        ];
    }

    public function label(array $shipment): array
    {
        return [
            'carrier' => 'shippo',
            'tracking_number' => 'SP-'.now()->format('YmdHis'),
            'label_url' => null,
            'payload' => $shipment,
        ];
    }
}
