<?php

use App\Enums\QuotaTransactionType;
use App\Enums\QuotaType;
use App\Exceptions\InsufficientQuotaException;
use App\Models\User;
use App\Models\UserQuota;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('newly registered user receives free tier quota of 1000 text and 800 media', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Klien Baru',
        'email' => 'klien@example.com',
        'password' => 'Password123!@#',
        'password_confirmation' => 'Password123!@#',
    ]);

    $response->assertRedirect(route('dashboard'));

    $user = User::query()->where('email', 'klien@example.com')->firstOrFail();
    $quota = $user->quota;

    expect($quota)->not->toBeNull()
        ->and($quota->max_devices)->toBe(1)
        ->and($quota->text_quota_total)->toBe(1000)
        ->and($quota->text_quota_remaining)->toBe(1000)
        ->and($quota->media_quota_total)->toBe(800)
        ->and($quota->media_quota_remaining)->toBe(800);

    $this->assertDatabaseHas('quota_transactions', [
        'user_id' => $user->id,
        'quota_type' => QuotaType::Text->value,
        'transaction_type' => QuotaTransactionType::InitialGrant->value,
        'amount' => 1000,
        'balance_after' => 1000,
    ]);

    $this->assertDatabaseHas('quota_transactions', [
        'user_id' => $user->id,
        'quota_type' => QuotaType::Media->value,
        'transaction_type' => QuotaTransactionType::InitialGrant->value,
        'amount' => 800,
        'balance_after' => 800,
    ]);
});

test('quota service throws exception when quota is insufficient', function () {
    $user = User::factory()->create();
    UserQuota::factory()->create([
        'user_id' => $user->id,
        'text_quota_total' => 1000,
        'text_quota_remaining' => 0,
    ]);

    $service = app(QuotaService::class);

    expect(fn () => $service->consume($user, QuotaType::Text, 1))
        ->toThrow(InsufficientQuotaException::class);
});

test('non admin user cannot access admin quota panel', function () {
    $client = User::factory()->create();

    $this->actingAs($client)
        ->get(route('admin.quotas.index'))
        ->assertForbidden();
});

test('admin can adjust user quota and record audit transaction', function () {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $client->id]);

    $this->actingAs($admin)
        ->post(route('admin.quotas.adjust', $client), [
            'quota_type' => 'text',
            'delta' => 500,
            'max_devices' => 2,
            'reason' => 'Manual bonus top-up',
        ])
        ->assertRedirect();

    $quota = $client->quota()->firstOrFail();

    expect($quota->text_quota_remaining)->toBe(1500)
        ->and($quota->text_quota_total)->toBe(1500)
        ->and($quota->max_devices)->toBe(2);

    $this->assertDatabaseHas('quota_transactions', [
        'user_id' => $client->id,
        'created_by' => $admin->id,
        'transaction_type' => QuotaTransactionType::AdminAdjustment->value,
        'amount' => 500,
        'description' => 'Manual bonus top-up',
    ]);
});

test('authenticated user can view dashboard, api keys, and messages pages', function () {
    config()->set('inertia.ssr.enabled', false);
    Http::fake([
        '*/ping' => Http::response('pong', 200),
    ]);

    $user = User::factory()->create();
    UserQuota::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('api-keys.index'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('messages.index'))
        ->assertOk();
});
