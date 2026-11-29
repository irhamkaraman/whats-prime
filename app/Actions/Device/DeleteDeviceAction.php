<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class DeleteDeviceAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function handle(Device $device): void
    {
        $this->wahaGateway->logoutSession($device->session_name);
        $this->wahaGateway->deleteSession($device->session_name);

        Cache::forget("waha:session:{$device->session_name}");

        $device->delete();
    }
}
