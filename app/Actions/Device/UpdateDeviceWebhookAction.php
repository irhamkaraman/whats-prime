<?php

namespace App\Actions\Device;

use App\Models\Device;
use App\Services\WebhookSecurityService;
use InvalidArgumentException;

class UpdateDeviceWebhookAction
{
    public function __construct(private readonly WebhookSecurityService $webhookSecurity) {}

    public function handle(Device $device, ?string $webhookUrl, bool $rotateSecret = false): Device
    {
        $cleanedUrl = $webhookUrl !== null ? trim($webhookUrl) : null;

        if ($cleanedUrl !== null && $cleanedUrl !== '' && ! $this->webhookSecurity->isSafeClientWebhookUrl($cleanedUrl)) {
            throw new InvalidArgumentException('Webhook URL must be a valid public HTTP(S) endpoint.');
        }

        $secret = $device->webhook_secret;

        if (($cleanedUrl !== null && $cleanedUrl !== '') && ($secret === null || $secret === '' || $rotateSecret)) {
            $secret = $this->webhookSecurity->generateSecret();
        }

        if ($cleanedUrl === null || $cleanedUrl === '') {
            $cleanedUrl = null;
        }

        $device->update([
            'webhook_url' => $cleanedUrl,
            'webhook_secret' => $secret,
        ]);

        return $device->fresh() ?? $device;
    }
}
