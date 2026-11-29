<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\DTOs\WahaQrData;
use App\Enums\DeviceStatus;
use App\Models\Device;

class FetchDeviceQrAction
{
    public function __construct(
        private readonly SyncDeviceStatusAction $syncStatus,
        private readonly WahaGatewayInterface $wahaGateway,
    ) {}

    /**
     * @return array{device: Device, qr: WahaQrData|null}
     */
    public function handle(Device $device): array
    {
        $syncedDevice = $this->syncStatus->handle($device, true);

        if ($syncedDevice->status !== DeviceStatus::ScanQrCode) {
            return [
                'device' => $syncedDevice,
                'qr' => null,
            ];
        }

        return [
            'device' => $syncedDevice,
            'qr' => $this->wahaGateway->getQrCode($syncedDevice->session_name),
        ];
    }
}
