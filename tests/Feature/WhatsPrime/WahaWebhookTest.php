<?php

use App\Enums\AutoReplyMatchType;
use App\Enums\MessageDirection;
use App\Jobs\ForwardClientWebhookJob;
use App\Models\AutoReplyRule;
use App\Models\Device;
use App\Models\MessageLog;
use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

test('waha webhook rejects requests with invalid signature when secret is configured', function () {
    config()->set('services.waha.webhook_secret', 'expected-secret');

    $this->postJson(route('webhooks.waha'), [
        'event' => 'message',
        'session' => 'wp_unknown',
    ])->assertUnauthorized();
});

test('waha webhook ignores unknown sessions outside whats-prime', function () {
    config()->set('services.waha.webhook_secret', 'expected-secret');

    $payload = json_encode([
        'event' => 'message',
        'session' => 'session_01m3m75agyzc09kj5kt54pwzgd',
        'payload' => [
            'id' => 'msg_foreign',
            'from' => '6281111111@c.us',
            'body' => 'Hello',
            'fromMe' => false,
        ],
    ], JSON_THROW_ON_ERROR);

    $hmac = hash_hmac('sha512', $payload, 'expected-secret');

    $this->withHeaders([
        'X-Webhook-Hmac' => $hmac,
        'X-Webhook-Hmac-Algorithm' => 'sha512',
        'Content-Type' => 'application/json',
    ])->postJson(route('webhooks.waha'), json_decode($payload, true))
        ->assertOk();

    expect(MessageLog::query()->count())->toBe(0);
});

test('waha webhook logs inbound message, triggers auto reply, and queues client webhook', function () {
    Queue::fake();
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sendText' => Http::response(['id' => 'reply_123'], 201),
    ]);

    config()->set('services.waha.webhook_secret', 'expected-secret');

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $device = Device::factory()->working()->create([
        'user_id' => $user->id,
        'webhook_url' => 'https://example.com/client-hook',
        'webhook_secret' => 'whsec_client',
    ]);

    AutoReplyRule::factory()->create([
        'device_id' => $device->id,
        'keyword' => 'harga',
        'match_type' => AutoReplyMatchType::Contains,
        'reply_text' => 'Daftar harga mulai Rp 50rb.',
        'is_active' => true,
    ]);

    $body = [
        'event' => 'message',
        'session' => $device->session_name,
        'payload' => [
            'id' => 'false_628999999@c.us_123',
            'from' => '628999999@c.us',
            'body' => 'Halo kak, info harga dong',
            'fromMe' => false,
            'hasMedia' => false,
        ],
    ];

    $raw = json_encode($body, JSON_THROW_ON_ERROR);
    $hmac = hash_hmac('sha512', $raw, 'expected-secret');

    $this->call(
        method: 'POST',
        uri: route('webhooks.waha'),
        server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_HMAC' => $hmac,
            'HTTP_X_WEBHOOK_HMAC_ALGORITHM' => 'sha512',
        ],
        content: $raw,
    )->assertOk();

    $this->assertDatabaseHas('message_logs', [
        'device_id' => $device->id,
        'direction' => MessageDirection::Inbound->value,
        'chat_id' => '628999999@c.us',
        'quota_charged' => 0,
    ]);

    $this->assertDatabaseHas('message_logs', [
        'device_id' => $device->id,
        'direction' => MessageDirection::Outbound->value,
        'body' => 'Daftar harga mulai Rp 50rb.',
        'quota_charged' => 1,
    ]);

    expect($user->quota()->firstOrFail()->text_quota_remaining)->toBe(999);

    Queue::assertPushed(ForwardClientWebhookJob::class, function (ForwardClientWebhookJob $job) use ($device): bool {
        return $job->deviceId === $device->id
            && ($job->payload['event'] ?? null) === 'message.inbound';
    });
});
