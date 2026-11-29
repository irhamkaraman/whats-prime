<?php

namespace App\Actions\Admin;

use App\Contracts\WahaGatewayInterface;
use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class ToggleWahaSessionStatusAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function start(string $sessionName): void
    {
        $session = $this->wahaGateway->startSession($sessionName);

        Device::query()
            ->where('session_name', $sessionName)
            ->update([
                'status' => $session->status->value,
                'phone_number' => $session->phoneNumber,
                'last_connected_at' => $session->status === DeviceStatus::Working ? now() : null,
            ]);

        Cache::forget("waha:session:{$sessionName}");
    }

    public function stop(string $sessionName): void
    {
        $session = $this->wahaGateway->stopSession($sessionName);

        Device::query()
            ->where('session_name', $sessionName)
            ->update([
                'status' => $session->status->value,
            ]);

        Cache::forget("waha:session:{$sessionName}");
    }
}
