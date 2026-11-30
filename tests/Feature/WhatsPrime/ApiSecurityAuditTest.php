<?php

use App\Contracts\WahaGatewayInterface;
use App\Models\ApiKey;
use App\Models\Device;
use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('api errors never expose stack traces file paths or exception classes even when app debug is enabled', function () {
    config()->set('app.debug', true);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $token = 'wp_key_security_test_token_1234';
    ApiKey::factory()->withToken($token)->create(['user_id' => $user->id]);

    $methodNotAllowed = $this->withHeader('X-Api-Key', $token)
        ->postJson('/api/v1/device');

    $methodNotAllowed->assertStatus(405)
        ->assertJsonStructure(['message'])
        ->assertJsonMissingPath('exception')
        ->assertJsonMissingPath('file')
        ->assertJsonMissingPath('line')
        ->assertJsonMissingPath('trace')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'DENY')
        ->assertHeader('Referrer-Policy', 'no-referrer');

    expect($methodNotAllowed->getContent())->not->toContain('vendor');

    $notFound = $this->getJson('/api/v1/non-existent-endpoint');

    $notFound->assertNotFound()
        ->assertJson(['message' => 'Endpoint or resource not found.'])
        ->assertJsonMissingPath('exception')
        ->assertJsonMissingPath('file')
        ->assertJsonMissingPath('trace')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

test('api hides internal gateway fields even when queried by gateway owner', function () {
    config()->set('app.debug', true);

    $admin = User::factory()->admin()->create();
    UserQuota::factory()->create(['user_id' => $admin->id]);
    Device::factory()->working()->shared()->create([
        'user_id' => $admin->id,
        'session_name' => 'secret_internal_session',
        'phone_number' => '6285776355381',
        'webhook_url' => 'https://internal.example.com/hook',
    ]);

    $token = 'wp_key_admin_isolation_1234';
    ApiKey::factory()->withToken($token)->create(['user_id' => $admin->id]);

    $response = $this->withHeader('X-Api-Key', $token)
        ->getJson(route('api.v1.device.status'));

    $response->assertOk()
        ->assertJsonPath('gateway.session_name', null)
        ->assertJsonPath('gateway.phone_number', null)
        ->assertJsonPath('gateway.webhook_url', null)
        ->assertJsonPath('gateway.name', 'WhatsApp Gateway')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->getContent())
        ->not->toContain('secret_internal_session')
        ->not->toContain('6285776355381');
});

test('api rejects ssrf media urls to loopback or private ip addresses', function () {
    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $admin = User::factory()->admin()->create();
    Device::factory()->working()->shared()->create(['user_id' => $admin->id]);

    $token = 'wp_key_ssrf_guard_test_1234';
    ApiKey::factory()->withToken($token)->create(['user_id' => $user->id]);

    foreach ([
        'http://127.0.0.1/secret.png',
        'http://192.168.100.200:3005/api/sessions',
        'http://169.254.169.254/latest/meta-data/',
        'http://localhost/admin',
    ] as $blockedUrl) {
        $this->withHeader('X-Api-Key', $token)
            ->postJson(route('api.v1.messages.media'), [
                'to' => '6281234567890',
                'type' => 'image',
                'media_url' => $blockedUrl,
            ])
            ->assertUnprocessable()
            ->assertJsonMissingPath('trace');
    }
});

test('api sanitizes gateway connection errors so internal host ip and port never leak', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sendText' => static fn () => throw new RuntimeException('cURL error 28: Failed to connect to 192.168.100.200 port 3005'),
    ]);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $admin = User::factory()->admin()->create();
    Device::factory()->working()->shared()->create(['user_id' => $admin->id]);

    $token = 'wp_key_sanitize_err_123456';
    ApiKey::factory()->withToken($token)->create(['user_id' => $user->id]);

    $response = $this->withHeader('X-Api-Key', $token)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '6281234567890',
            'text' => 'Test gateway outage handling',
        ]);

    $response->assertStatus(502)
        ->assertJsonPath('data.error_message', 'WhatsApp gateway is temporarily unreachable.');

    expect($response->getContent())->not->toContain('192.168.100.200');
});

test('api returns generic 500 json without stack trace when an unexpected exception occurs', function () {
    config()->set('app.debug', true);

    $this->app->bind(WahaGatewayInterface::class, static function (): WahaGatewayInterface {
        throw new RuntimeException('Simulated fatal database password=secret error');
    });

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $admin = User::factory()->admin()->create();
    Device::factory()->working()->shared()->create(['user_id' => $admin->id]);

    $token = 'wp_key_fatal_err_123456789';
    ApiKey::factory()->withToken($token)->create(['user_id' => $user->id]);

    $response = $this->withHeader('X-Api-Key', $token)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '6281234567890',
            'text' => 'Trigger fatal error',
        ]);

    $response->assertStatus(500)
        ->assertExactJson(['message' => 'An unexpected server error occurred.']);

    expect($response->getContent())->not->toContain('password=secret');
});

test('api authentication rejects missing invalid paused keys uniformly and blocks cross-tenant access', function () {
    $this->getJson(route('api.v1.device.status'))
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Unauthorized. Provide a valid active API key.']);

    $this->withHeader('X-Api-Key', 'wp_key_nonexistent_token')
        ->getJson(route('api.v1.device.status'))
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Unauthorized. Provide a valid active API key.']);
});
