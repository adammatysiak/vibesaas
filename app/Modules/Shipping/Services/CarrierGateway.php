<?php

namespace App\Modules\Shipping\Services;

class CarrierGateway
{
    public function quote(array $shipment): array
    {
        return [
            'carrier' => $shipment['carrier'] ?? 'manual',
            'service' => $shipment['service'] ?? 'standard',
            'amount' => 0,
            'currency' => 'USD',
        ];
    }

    public function label(array $shipment): array
    {
        return [
            'tracking_number' => 'MANUAL-'.now()->format('YmdHis'),
            'label_url' => null,
            'payload' => $shipment,
        ];
    }
}
