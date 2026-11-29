<?php

namespace App\Jobs;

use App\Models\Device;
use App\Services\WebhookSecurityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class ForwardClientWebhookJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @var array<int, int>
     */
    public array $backoff = [10, 30, 90];

    public int $timeout = 15;

    /**
     * @param  array<string, mixed>  $payload
     */
    public function __construct(
        public readonly int $deviceId,
        public readonly array $payload,
    ) {}

    public function handle(WebhookSecurityService $security): void
    {
        $device = Device::query()->find($this->deviceId);

        if ($device === null || $device->webhook_url === null || $device->webhook_url === '') {
            return;
        }

        if (! $security->isSafeClientWebhookUrl($device->webhook_url)) {
            return;
        }

        $body = json_encode($this->payload, JSON_THROW_ON_ERROR);
        $headers = [
            'Content-Type' => 'application/json',
            'X-WhatsPrime-Event' => (string) ($this->payload['event'] ?? 'message'),
        ];

        if ($device->webhook_secret !== null && $device->webhook_secret !== '') {
            $headers['X-WhatsPrime-Signature'] = $security->signPayload($body, $device->webhook_secret);
        }

        Http::connectTimeout(5)
            ->timeout(10)
            ->withHeaders($headers)
            ->withBody($body, 'application/json')
            ->post($device->webhook_url)
            ->throw();
    }
}
