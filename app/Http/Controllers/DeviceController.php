<?php

namespace App\Http\Controllers;

use App\Actions\Device\DeleteDeviceAction;
use App\Actions\Device\ProvisionDeviceAction;
use App\Actions\Device\UpdateDeviceWebhookAction;
use App\Exceptions\DeviceLimitExceededException;
use App\Exceptions\WahaGatewayException;
use App\Http\Requests\Device\StoreDeviceRequest;
use App\Http\Requests\Device\UpdateDeviceWebhookRequest;
use App\Http\Resources\DeviceResource;
use App\Models\Device;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class DeviceController extends Controller
{
    public function index(Request $request, QuotaService $quotaService): Response
    {
        $user = $request->user();
        $devices = $user->devices()
            ->where('is_shared', false)
            ->latest('id')
            ->get();

        $sharedDevices = Device::query()
            ->sharedWorking()
            ->latest('id')
            ->get();

        return Inertia::render('devices/Index', [
            'devices' => DeviceResource::collection($devices)->resolve(),
            'sharedDevices' => DeviceResource::collection($sharedDevices)->resolve(),
            'quotaSummary' => $quotaService->getCachedSummary($user),
            'userTokenPrefix' => $user->api_token_prefix,
            'userTokenLastUsedAt' => $user->api_token_last_used_at?->toIso8601String(),
            'revealedUserToken' => $request->session()->get('revealed_user_token'),
            'revealedToken' => $request->session()->get('revealed_token'),
            'revealedWebhookSecret' => $request->session()->get('revealed_webhook_secret'),
        ]);
    }

    public function store(StoreDeviceRequest $request, ProvisionDeviceAction $action): RedirectResponse
    {
        try {
            $result = $action->handle($request->user(), $request->string('name')->toString());
        } catch (DeviceLimitExceededException|WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back()->withErrors(['name' => $exception->getMessage()]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Device created. Save your API token now.']);

        return to_route('devices.index')->with('revealed_token', [
            'device_id' => $result['device']->public_id,
            'token' => $result['plain_token'],
        ]);
    }

    public function updateWebhook(
        UpdateDeviceWebhookRequest $request,
        Device $device,
        UpdateDeviceWebhookAction $action,
    ): RedirectResponse {
        try {
            $updated = $action->handle(
                device: $device,
                webhookUrl: $request->input('webhook_url'),
                rotateSecret: $request->boolean('rotate_secret'),
            );
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['webhook_url' => $exception->getMessage()]);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Webhook configuration updated.']);

        $redirect = to_route('devices.index');

        if ($updated->webhook_secret !== null && ($request->boolean('rotate_secret') || $request->filled('webhook_url'))) {
            $redirect->with('revealed_webhook_secret', [
                'device_id' => $updated->public_id,
                'secret' => $updated->webhook_secret,
            ]);
        }

        return $redirect;
    }

    public function destroy(Device $device, DeleteDeviceAction $action): RedirectResponse
    {
        Gate::authorize('delete', $device);

        try {
            $action->handle($device);
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Device removed.']);

        return to_route('devices.index');
    }
}
