<?php

namespace App\Modules\Shipping\Services;

interface CarrierAdapter
{
    public function quote(array $shipment): array;

    public function label(array $shipment): array;
}
