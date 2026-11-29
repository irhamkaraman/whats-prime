<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Services\DeviceTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class DeviceTokenController extends Controller
{
    public function store(Device $device, DeviceTokenService $tokenService): RedirectResponse
    {
        Gate::authorize('update', $device);

        $plainToken = $tokenService->rotate($device);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'New API token generated. Copy it now before leaving.']);

        return to_route('devices.index')->with('revealed_token', [
            'device_id' => $device->public_id,
            'token' => $plainToken,
        ]);
    }
}
