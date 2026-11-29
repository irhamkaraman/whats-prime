<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class StopDeviceSessionAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function handle(Device $device): Device
    {
        $session = $this->wahaGateway->stopSession($device->session_name);

        $device->update([
            'status' => $session->status,
        ]);

        Cache::forget("waha:session:{$device->session_name}");

        return $device->fresh() ?? $device;
    }
}
