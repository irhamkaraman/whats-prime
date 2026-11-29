<?php

namespace App\Actions\Device;

use App\Contracts\WahaGatewayInterface;
use App\Exceptions\DeviceLimitExceededException;
use App\Models\Device;
use App\Models\User;
use App\Services\DeviceTokenService;
use App\Services\QuotaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ProvisionDeviceAction
{
    public function __construct(
        private readonly QuotaService $quotaService,
        private readonly DeviceTokenService $tokenService,
        private readonly WahaGatewayInterface $wahaGateway,
    ) {}

    /**
     * @return array{device: Device, plain_token: string}
     */
    public function handle(User $user, string $name): array
    {
        $quota = $this->quotaService->getOrCreateQuota($user);

        return Cache::lock("device:provision:{$user->id}", 10)->block(5, function () use ($user, $name, $quota): array {
            $device = DB::transaction(function () use ($user, $name, $quota): Device {
                $currentCount = Device::query()
                    ->where('user_id', $user->id)
                    ->where('is_shared', false)
                    ->lockForUpdate()
                    ->count();

                if ($currentCount >= $quota->max_devices) {
                    throw new DeviceLimitExceededException($quota->max_devices);
                }

                $publicId = (string) Str::ulid();

                return Device::query()->create([
                    'public_id' => $publicId,
                    'user_id' => $user->id,
                    'name' => trim($name),
                    'session_name' => 'wp_'.strtolower($publicId),
                    'is_shared' => false,
                ]);
            });

            $plainToken = $this->tokenService->rotate($device);

            try {
                $webhookBase = rtrim((string) config('services.waha.webhook_public_url', ''), '/');
                $webhookUrl = $webhookBase !== '' ? $webhookBase.'/api/webhooks/waha' : null;
                $webhookSecret = config('services.waha.webhook_secret');

                $session = $this->wahaGateway->createSession(
                    sessionName: $device->session_name,
                    webhookUrl: $webhookUrl,
                    webhookSecret: is_string($webhookSecret) ? $webhookSecret : null,
                );

                $device->update([
                    'status' => $session->status,
                    'phone_number' => $session->phoneNumber,
                ]);
            } catch (Throwable $exception) {
                $device->delete();

                throw $exception;
            }

            return [
                'device' => $device->fresh() ?? $device,
                'plain_token' => $plainToken,
            ];
        });
    }
}
