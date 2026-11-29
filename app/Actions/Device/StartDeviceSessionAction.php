<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Support\Facades\Cache;

class StartDeviceSessionAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function handle(Device $device): Device
    {
        $existing = $this->wahaGateway->getSession($device->session_name);

        if ($existing === null) {
            $webhookBase = rtrim((string) config('services.waha.webhook_public_url', ''), '/');
            $webhookUrl = $webhookBase !== '' ? $webhookBase.'/api/webhooks/waha' : null;
            $webhookSecret = config('services.waha.webhook_secret');

            $session = $this->wahaGateway->createSession(
                sessionName: $device->session_name,
                webhookUrl: $webhookUrl,
                webhookSecret: is_string($webhookSecret) ? $webhookSecret : null,
            );
        } else {
            $session = $this->wahaGateway->startSession($device->session_name);
        }

        $device->update([
            'status' => $session->status,
            'phone_number' => $session->phoneNumber ?? $device->phone_number,
            'last_connected_at' => $session->status === DeviceStatus::Working ? now() : $device->last_connected_at,
        ]);

        Cache::forget("waha:session:{$device->session_name}");

        return $device->fresh() ?? $device;
    }
}
