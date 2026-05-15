<?php

namespace App\Modules\Shipping\Services;

interface CarrierAdapter
{
    /**
     * @param  array<string,mixed>  $shipment
     * @return array<string,mixed>
     */
    public function quote(array $shipment): array;

    /**
     * @param  array<string,mixed>  $shipment
     * @return array<string,mixed>
     */
    public function label(array $shipment): array;
}
