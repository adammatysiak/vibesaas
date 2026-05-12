<?php

namespace App\Modules\Shipping\Services;

class CarrierGateway
{
    public function __construct(
        private readonly ShippoCarrierAdapter $shippo,
        private readonly EasyPostCarrierAdapter $easyPost,
    ) {}

    public function quote(array $shipment): array
    {
        return $this->adapterFor($shipment['carrier'] ?? null)->quote($shipment);
    }

    public function label(array $shipment): array
    {
        return $this->adapterFor($shipment['carrier'] ?? null)->label($shipment);
    }

    private function adapterFor(?string $carrier): CarrierAdapter
    {
        return match (strtolower((string) $carrier)) {
            'shippo' => $this->shippo,
            'easypost' => $this->easyPost,
            default => new class implements CarrierAdapter
            {
                public function quote(array $shipment): array
                {
                    return [
                        'carrier' => $shipment['carrier'] ?? 'manual',
                        'service' => $shipment['service'] ?? 'standard',
                        'amount' => 0,
                        'currency' => $shipment['currency'] ?? 'USD',
                    ];
                }

                public function label(array $shipment): array
                {
                    return [
                        'carrier' => $shipment['carrier'] ?? 'manual',
                        'tracking_number' => 'MANUAL-'.now()->format('YmdHis'),
                        'label_url' => null,
                        'payload' => $shipment,
                    ];
                }
            },
        };
    }
}
