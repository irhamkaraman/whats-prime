<?php

namespace App\Http\Middleware;

use App\Exceptions\DeviceNotConnectedException;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\User;
use App\Services\ApiKeyService;
use App\Services\DeviceTokenService;
use App\Services\SendingDeviceResolverService;
use App\Services\UserTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDeviceApiToken
{
    public function __construct(
        private readonly ApiKeyService $apiKeyService,
        private readonly DeviceTokenService $deviceTokenService,
        private readonly UserTokenService $userTokenService,
        private readonly SendingDeviceResolverService $deviceResolver,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = trim((string) ($request->header('X-Api-Key') ?? $request->bearerToken() ?? ''));

        if ($token === '') {
            return response()->json([
                'message' => 'Unauthorized. Provide a valid active API key.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $apiKey = $this->apiKeyService->findActiveKey($token);

        if ($apiKey !== null) {
            $request->attributes->set('api_user', $apiKey->user);
            $request->attributes->set('api_key', $apiKey);

            $apiKeyId = $apiKey->id;
            defer(static function () use ($apiKeyId): void {
                ApiKey::query()
                    ->where('id', $apiKeyId)
                    ->update(['last_used_at' => now()]);
            });

            return $this->resolveAndContinue($request, $next, $apiKey->user);
        }

        $device = $this->deviceTokenService->findActiveDevice($token);

        if ($device !== null) {
            $request->attributes->set('api_user', $device->user);
            $request->attributes->set('api_device', $device);

            $deviceId = $device->id;
            defer(static function () use ($deviceId): void {
                Device::query()
                    ->where('id', $deviceId)
                    ->update(['api_token_last_used_at' => now()]);
            });

            return $next($request);
        }

        $user = $this->userTokenService->findActiveUser($token);

        if ($user === null) {
            return response()->json([
                'message' => 'Unauthorized. Provide a valid active API key.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        $request->attributes->set('api_user', $user);

        return $this->resolveAndContinue($request, $next, $user);
    }

    private function resolveAndContinue(Request $request, Closure $next, User $user): Response
    {
        try {
            $requestedDeviceId = $request->input('device_id');
            $resolvedDevice = $this->deviceResolver->resolveForUser(
                $user,
                is_string($requestedDeviceId) ? $requestedDeviceId : null,
            );
            $request->attributes->set('api_device', $resolvedDevice);
        } catch (DeviceNotConnectedException $exception) {
            if ($request->isMethod('GET')) {
                $request->attributes->set('api_device', null);

                return $next($request);
            }

            return response()->json([
                'message' => $exception->getMessage(),
            ], Response::HTTP_CONFLICT);
        }

        return $next($request);
    }
}
