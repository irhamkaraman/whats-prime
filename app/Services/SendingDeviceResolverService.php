<?php

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Exceptions\DeviceNotConnectedException;
use App\Models\Device;
use App\Models\User;

class SendingDeviceResolverService
{
    public function resolveForUser(User $user, ?string $requestedPublicId = null): Device
    {
        if ($requestedPublicId !== null && $requestedPublicId !== '') {
            $owned = Device::query()
                ->where('user_id', $user->id)
                ->where('public_id', $requestedPublicId)
                ->first();

            if ($owned !== null) {
                return $owned;
            }

            $sharedRequested = Device::query()
                ->sharedWorking()
                ->where('public_id', $requestedPublicId)
                ->first();

            if ($sharedRequested !== null) {
                return $sharedRequested;
            }

            throw new DeviceNotConnectedException('Selected WhatsApp device is unavailable or not connected.');
        }

        $ownWorking = Device::query()
            ->where('user_id', $user->id)
            ->where('status', DeviceStatus::Working)
            ->latest('id')
            ->first();

        if ($ownWorking !== null) {
            return $ownWorking;
        }

        $shared = Device::query()
            ->sharedWorking()
            ->latest('id')
            ->first();

        if ($shared !== null) {
            return $shared;
        }

        throw new DeviceNotConnectedException('No active WhatsApp device or shared gateway is currently available.');
    }
}
