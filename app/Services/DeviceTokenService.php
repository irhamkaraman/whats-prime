<?php

namespace App\Services;

use App\Models\Device;
use Illuminate\Support\Str;

class DeviceTokenService
{
    public function rotate(Device $device): string
    {
        $plainToken = 'wp_live_'.Str::random(40);

        $device->update([
            'api_token_hash' => $this->hash($plainToken),
            'api_token_prefix' => substr($plainToken, 0, 14),
        ]);

        return $plainToken;
    }

    public function findActiveDevice(string $plainToken): ?Device
    {
        if ($plainToken === '') {
            return null;
        }

        $hash = $this->hash($plainToken);
        $device = Device::query()
            ->with('user')
            ->where('api_token_hash', $hash)
            ->first();

        if ($device === null || $device->api_token_hash === null) {
            return null;
        }

        return hash_equals($device->api_token_hash, $hash) ? $device : null;
    }

    public function hash(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }
}
