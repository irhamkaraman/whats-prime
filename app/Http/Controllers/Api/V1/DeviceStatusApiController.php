<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Device\SyncDeviceStatusAction;
use App\Exceptions\WahaGatewayException;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiKeyResource;
use App\Http\Resources\DeviceResource;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceStatusApiController extends Controller
{
    public function __invoke(
        Request $request,
        QuotaService $quotaService,
        SyncDeviceStatusAction $syncStatus,
    ): JsonResponse {
        /** @var User $actor */
        $actor = $request->attributes->get('api_user');
        /** @var ApiKey|null $apiKey */
        $apiKey = $request->attributes->get('api_key');
        /** @var Device|null $device */
        $device = $request->attributes->get('api_device');

        if ($device !== null) {
            try {
                $device = $syncStatus->handle($device);
            } catch (WahaGatewayException) {
            }
        }

        return response()->json([
            'gateway' => $device !== null ? (new DeviceResource($device))->resolve() : null,
            'api_key' => $apiKey !== null ? (new ApiKeyResource($apiKey))->resolve() : null,
            'quota' => $quotaService->getCachedSummary($actor),
        ]);
    }
}
