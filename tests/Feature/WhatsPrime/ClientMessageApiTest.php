<?php

use App\Enums\MessageStatus;
use App\Enums\MessageType;
use App\Models\Device;
use App\Models\User;
use App\Models\UserQuota;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('client api rejects requests without valid device token', function () {
    $this->postJson(route('api.v1.messages.text'), [
        'to' => '6281234567890',
        'text' => 'Hello',
    ])->assertUnauthorized();
});

test('client api sends text message and decrements text quota', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sendText' => Http::response([
            'id' => 'true_6281234567890@c.us_ABC123',
        ], 201),
    ]);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $token = 'wp_live_test_token_1234567890';
    $device = Device::factory()
        ->working()
        ->withApiToken($token)
        ->create(['user_id' => $user->id]);

    $response = $this->withHeader('X-Api-Key', $token)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '081234567890',
            'text' => 'Hello WhatsPrime',
        ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', MessageStatus::Sent->value)
        ->assertJsonPath('data.chat_id', '6281234567890@c.us')
        ->assertJsonPath('quota.text_remaining', 999)
        ->assertJsonPath('quota.media_remaining', 800);

    expect($user->quota()->firstOrFail()->text_quota_remaining)->toBe(999);
});

test('client api sends media message and decrements media quota', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sendImage' => Http::response([
            'id' => 'true_6281234567890@c.us_IMG123',
        ], 201),
    ]);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $token = 'wp_live_media_token_1234567890';
    Device::factory()
        ->working()
        ->withApiToken($token)
        ->create(['user_id' => $user->id]);

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson(route('api.v1.messages.media'), [
            'to' => '6281234567890',
            'type' => MessageType::Image->value,
            'media_url' => 'https://example.com/banner.png',
            'caption' => 'Promo',
        ]);

    $response->assertCreated()
        ->assertJsonPath('quota.text_remaining', 1000)
        ->assertJsonPath('quota.media_remaining', 799);
});

test('client api refunds quota when waha gateway returns failure', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/sendText' => Http::response(['message' => 'Session crashed'], 500),
    ]);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $token = 'wp_live_refund_token_1234567890';
    Device::factory()
        ->working()
        ->withApiToken($token)
        ->create(['user_id' => $user->id]);

    $this->withHeader('X-Api-Key', $token)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '6281234567890',
            'text' => 'Should refund',
        ])
        ->assertStatus(502)
        ->assertJsonPath('data.status', MessageStatus::Failed->value)
        ->assertJsonPath('quota.text_remaining', 1000);

    expect($user->quota()->firstOrFail()->text_quota_remaining)->toBe(1000);
});

test('client api returns conflict when device is stopped', function () {
    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);
    $token = 'wp_live_stopped_token_1234567890';
    Device::factory()
        ->withApiToken($token)
        ->create(['user_id' => $user->id]);

    $this->withHeader('X-Api-Key', $token)
        ->postJson(route('api.v1.messages.text'), [
            'to' => '6281234567890',
            'text' => 'Blocked',
        ])
        ->assertConflict();

    expect($user->quota()->firstOrFail()->text_quota_remaining)->toBe(1000);
});
