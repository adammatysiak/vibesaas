<?php

namespace App\Modules\Shipping\Services;

class ShippoCarrierAdapter implements CarrierAdapter
{
    /**
     * @param  array<string,mixed>  $shipment
     * @return array<string,mixed>
     */
    public function quote(array $shipment): array
    {
        $declaredValue = $shipment['declared_value'] ?? 0;
        $baseAmount = is_numeric($declaredValue) ? (float) $declaredValue : 0.0;

        return [
            'carrier' => 'shippo',
            'service' => $shipment['service'] ?? 'ground',
            'amount' => $baseAmount * 0.03 + 5.5,
            'currency' => $shipment['currency'] ?? 'USD',
        ];
    }

    /**
     * @param  array<string,mixed>  $shipment
     * @return array<string,mixed>
     */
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
