<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\DTOs\WahaSessionData;
use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class SyncDeviceStatusAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function handle(Device $device, bool $forceRefresh = false): Device
    {
        $cacheKey = "waha:session:{$device->session_name}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        /** @var WahaSessionData|null $session */
        $session = Cache::remember(
            $cacheKey,
            3,
            fn (): ?WahaSessionData => $this->wahaGateway->getSession($device->session_name),
        );

        if ($session === null) {
            if ($device->status !== DeviceStatus::Stopped) {
                $device->update(['status' => DeviceStatus::Stopped]);
            }

            return $device->fresh() ?? $device;
        }

        $device->update([
            'status' => $session->status,
            'phone_number' => $session->phoneNumber ?? $device->phone_number,
            'last_connected_at' => $session->status === DeviceStatus::Working ? now() : $device->last_connected_at,
        ]);

        return $device->fresh() ?? $device;
    }
}
