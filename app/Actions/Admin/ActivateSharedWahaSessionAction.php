<?php

namespace App\Actions\Admin;

use App\Contracts\WahaGatewayInterface;
use App\Enums\DeviceStatus;
use App\Exceptions\WahaGatewayException;
use App\Models\Device;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ActivateSharedWahaSessionAction
{
    public function __construct(private readonly WahaGatewayInterface $wahaGateway) {}

    public function activate(User $admin, string $sessionName, ?string $displayName = null): Device
    {
        $session = $this->wahaGateway->getSession($sessionName);

        if ($session === null) {
            throw new WahaGatewayException("WAHA session '{$sessionName}' was not found.", 404);
        }

        if ($session->status !== DeviceStatus::Working) {
            $session = $this->wahaGateway->startSession($sessionName);
        }

        $device = Device::query()->where('session_name', $sessionName)->first();
        $resolvedName = trim((string) ($displayName ?: $session->pushName ?: "Shared Gateway ({$sessionName})"));

        if ($device === null) {
            $device = Device::query()->create([
                'public_id' => (string) Str::ulid(),
                'user_id' => $admin->id,
                'name' => $resolvedName,
                'session_name' => $session->name,
                'phone_number' => $session->phoneNumber,
                'status' => $session->status,
                'is_shared' => true,
                'last_connected_at' => $session->status === DeviceStatus::Working ? now() : null,
            ]);
        } else {
            $device->update([
                'name' => $displayName !== null && trim($displayName) !== '' ? trim($displayName) : $device->name,
                'phone_number' => $session->phoneNumber ?? $device->phone_number,
                'status' => $session->status,
                'is_shared' => true,
                'last_connected_at' => $session->status === DeviceStatus::Working ? now() : $device->last_connected_at,
            ]);
        }

        Cache::forget("waha:session:{$sessionName}");

        return $device->fresh() ?? $device;
    }

    public function deactivate(string $sessionName): void
    {
        Device::query()
            ->where('session_name', $sessionName)
            ->update(['is_shared' => false]);

        Cache::forget("waha:session:{$sessionName}");
    }
}
