<?php

use App\Enums\DeviceStatus;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('admin sees live waha sessions and can activate one as shared gateway', function () {
    config()->set('inertia.ssr.enabled', false);
    Http::preventStrayRequests();
    Http::fake([
        '*/ping' => Http::response('pong', 200),
        '*/api/sessions?all=true' => Http::response([
            [
                'name' => 'session_existing_01',
                'status' => 'WORKING',
                'me' => [
                    'id' => '6285776355381@c.us',
                    'pushName' => 'Next',
                ],
            ],
        ], 200),
        '*/api/sessions/session_existing_01' => Http::response([
            'name' => 'session_existing_01',
            'status' => 'WORKING',
            'me' => [
                'id' => '6285776355381@c.us',
                'pushName' => 'Next',
            ],
        ], 200),
    ]);

    $admin = User::factory()->admin()->create();
    UserQuota::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin)
        ->get(route('admin.quotas.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->post(route('admin.waha-sessions.activate'), [
            'session_name' => 'session_existing_01',
            'name' => 'Shared WA Gateway',
        ])
        ->assertRedirect();

    $device = Device::query()->where('session_name', 'session_existing_01')->firstOrFail();

    expect($device->is_shared)->toBeTrue()
        ->and($device->status)->toBe(DeviceStatus::Working)
        ->and($device->phone_number)->toBe('6285776355381')
        ->and($device->name)->toBe('Shared WA Gateway');
});

test('client creates api key with quota limit and sends via admin active session', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sessions/*' => Http::response(['name' => 'session_shared_live', 'status' => 'WORKING'], 200),
        '*/api/sendText' => Http::response(['id' => 'msg_shared_123'], 201),
    ]);

    $admin = User::factory()->admin()->create();
    UserQuota::factory()->create(['user_id' => $admin->id]);
    $sharedDevice = Device::factory()
        ->working()
        ->shared()
        ->create([
            'user_id' => $admin->id,
            'session_name' => 'session_shared_live',
        ]);

    $client = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $client->id]);

    $this->actingAs($client)
        ->post(route('api-keys.store'), [
            'name' => 'App Production',
            'text_quota_limit' => 1,
            'media_quota_limit' => 5,
        ])
        ->assertRedirect(route('api-keys.index'));

    $revealed = session('revealed_api_key');
    $plainToken = $revealed['token'];

    expect($plainToken)->toBeString()->toStartWith('wp_key_');

    $this->withHeader('X-Api-Key', $plainToken)
        ->getJson(route('api.v1.device.status'))
        ->assertOk()
        ->assertJsonPath('gateway.phone_number', null)
        ->assertJsonPath('gateway.session_name', null)
        ->assertJsonPath('gateway.name', 'WhatsApp Gateway');

    $this->withHeader('X-Api-Key', $plainToken)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '082338520959',
            'text' => 'Test message via shared gateway',
        ])
        ->assertCreated()
        ->assertJsonPath('api_key.text_quota_used', 1)
        ->assertJsonPath('quota.text_remaining', 999);

    $this->withHeader('X-Api-Key', $plainToken)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '082338520959',
            'text' => 'Exceeds key limit',
        ])
        ->assertStatus(402);

    expect($client->quota()->firstOrFail()->text_quota_remaining)->toBe(999)
        ->and($admin->quota()->firstOrFail()->text_quota_remaining)->toBe(1000);

    $apiKey = ApiKey::query()->where('user_id', $client->id)->firstOrFail();

    $this->assertDatabaseHas('message_logs', [
        'user_id' => $client->id,
        'device_id' => $sharedDevice->id,
        'api_key_id' => $apiKey->id,
        'chat_id' => '6282338520959@c.us',
        'quota_charged' => 1,
    ]);
});

test('client can update api key quota limit and pause key', function () {
    $client = User::factory()->create();
    $apiKey = ApiKey::factory()->withToken('wp_key_pause_test_123456')->create([
        'user_id' => $client->id,
        'text_quota_limit' => 10,
    ]);

    $this->actingAs($client)
        ->patch(route('api-keys.update', $apiKey), [
            'name' => 'Updated Key',
            'text_quota_limit' => 25,
            'media_quota_limit' => 15,
            'is_active' => false,
        ])
        ->assertRedirect();

    $apiKey->refresh();

    expect($apiKey->name)->toBe('Updated Key')
        ->and($apiKey->text_quota_limit)->toBe(25)
        ->and($apiKey->media_quota_limit)->toBe(15)
        ->and($apiKey->is_active)->toBeFalse();

    $this->withHeader('X-Api-Key', 'wp_key_pause_test_123456')
        ->postJson(route('api.v1.messages.text'), [
            'to' => '082338520959',
            'text' => 'Paused key',
        ])
        ->assertUnauthorized();
});

test('user cannot manage another users api key', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $apiKey = ApiKey::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($other)
        ->patch(route('api-keys.update', $apiKey), [
            'name' => 'Hijack',
            'is_active' => false,
        ])
        ->assertForbidden();

    $this->actingAs($other)
        ->delete(route('api-keys.destroy', $apiKey))
        ->assertForbidden();
});

test('non admin user cannot manage waha sessions', function () {
    $client = User::factory()->create();

    $this->actingAs($client)
        ->post(route('admin.waha-sessions.activate'), [
            'session_name' => 'session_existing_01',
        ])
        ->assertForbidden();
});
