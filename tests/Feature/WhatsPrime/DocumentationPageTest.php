<?php

use App\Models\User;
use App\Services\QuotaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('public documentation page renders successfully for guests', function (): void {
    $response = $this->get(route('docs.index'));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page): Assert => $page
        ->component('docs/Index')
        ->where('platformSpecs.freeTier.maxDevices', QuotaService::FREE_MAX_DEVICES)
        ->where('platformSpecs.freeTier.textQuota', QuotaService::FREE_TEXT_QUOTA)
        ->where('platformSpecs.freeTier.mediaQuota', QuotaService::FREE_MEDIA_QUOTA)
        ->where('platformSpecs.rateLimits.apiIpPerMinute', 120)
        ->where('platformSpecs.rateLimits.clientApiPerMinute', 60)
        ->where('platformSpecs.rateLimits.wahaWebhookPerMinute', 300)
        ->where('platformSpecs.mediaMaxKilobytes', 10240)
    );
});

test('authenticated users can also access the documentation page', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('docs.index'));

    $response->assertSuccessful();
    $response->assertInertia(fn (Assert $page): Assert => $page
        ->component('docs/Index')
        ->has('auth.user')
    );
});
