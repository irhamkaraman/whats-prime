<?php

namespace App\Http\Controllers;

use App\Actions\Device\FetchDeviceQrAction;
use App\Actions\Device\RequestPairingCodeAction;
use App\Actions\Device\StartDeviceSessionAction;
use App\Actions\Device\StopDeviceSessionAction;
use App\Actions\Device\SyncDeviceStatusAction;
use App\Exceptions\WahaGatewayException;
use App\Http\Requests\Device\RequestPairingCodeRequest;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class DevicePairingController extends Controller
{
    public function start(Device $device, StartDeviceSessionAction $action): RedirectResponse
    {
        Gate::authorize('update', $device);

        try {
            $action->handle($device);
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Session started.']);

        return back();
    }

    public function stop(Device $device, StopDeviceSessionAction $action): RedirectResponse
    {
        Gate::authorize('update', $device);

        try {
            $action->handle($device);
        } catch (WahaGatewayException $exception) {
            Inertia::flash('toast', ['type' => 'error', 'message' => $exception->getMessage()]);

            return back();
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Session stopped.']);

        return back();
    }

    public function status(Device $device, SyncDeviceStatusAction $action): JsonResponse
    {
        Gate::authorize('view', $device);

        try {
            $synced = $action->handle($device);
        } catch (WahaGatewayException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_BAD_GATEWAY);
        }

        return response()->json([
            'id' => $synced->public_id,
            'status' => $synced->status->value,
            'phone_number' => $synced->phone_number,
            'last_connected_at' => $synced->last_connected_at?->toIso8601String(),
        ]);
    }

    public function qr(Device $device, FetchDeviceQrAction $action): JsonResponse
    {
        Gate::authorize('view', $device);

        try {
            $result = $action->handle($device);
        } catch (WahaGatewayException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_BAD_GATEWAY);
        }

        $synced = $result['device'];
        $qr = $result['qr'];

        return response()->json([
            'id' => $synced->public_id,
            'status' => $synced->status->value,
            'phone_number' => $synced->phone_number,
            'qr' => $qr !== null ? [
                'mimetype' => $qr->mimeType,
                'data' => $qr->base64Data,
            ] : null,
        ]);
    }

    public function pairingCode(
        RequestPairingCodeRequest $request,
        Device $device,
        RequestPairingCodeAction $action,
    ): JsonResponse {
        try {
            $code = $action->handle($device, $request->string('phone_number')->toString());
        } catch (WahaGatewayException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_BAD_GATEWAY);
        }

        return response()->json([
            'code' => $code,
        ]);
    }
}
