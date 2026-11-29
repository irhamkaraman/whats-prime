<?php

namespace App\Actions\Admin;

use App\Contracts\WahaGatewayInterface;
use App\DTOs\WahaSessionData;
use App\Enums\DeviceStatus;
use App\Models\Device;
use Throwable;

class ListWahaSessionsAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    /**
     * @return array<int, array{session_name: string, status: string, phone_number: string|null, push_name: string|null, device_id: string|null, device_name: string|null, owner_email: string|null, is_shared: bool}>
     */
    public function handle(): array
    {
        try {
            $liveSessions = $this->wahaGateway->listSessions();
        } catch (Throwable) {
            return [];
        }

        $sessionNames = array_map(
            static fn (WahaSessionData $session): string => $session->name,
            $liveSessions,
        );

        $registered = Device::query()
            ->with('user')
            ->whereIn('session_name', $sessionNames)
            ->get()
            ->keyBy('session_name');

        return array_map(function (WahaSessionData $session) use ($registered): array {
            /** @var Device|null $device */
            $device = $registered->get($session->name);

            if ($device !== null && ($device->status !== $session->status || $device->phone_number !== $session->phoneNumber)) {
                $device->update([
                    'status' => $session->status,
                    'phone_number' => $session->phoneNumber ?? $device->phone_number,
                    'last_connected_at' => $session->status === DeviceStatus::Working ? now() : $device->last_connected_at,
                ]);
            }

            return [
                'session_name' => $session->name,
                'status' => $session->status->value,
                'phone_number' => $session->phoneNumber,
                'push_name' => $session->pushName,
                'device_id' => $device?->public_id,
                'device_name' => $device?->name,
                'owner_email' => $device?->user?->email,
                'is_shared' => $device !== null ? $device->is_shared : false,
            ];
        }, $liveSessions);
    }
}
