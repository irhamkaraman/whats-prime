<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home page server-renders free service seo meta tags and json-ld', function (): void {
    $response = $this->get(route('home'));

    $response->assertSuccessful();
    $response->assertSee('id="seo-description"', false);
    $response->assertSee('id="seo-canonical"', false);
    $response->assertSee('1,000 free messages per month', false);
    $response->assertSee('isAccessibleForFree":true', false);
    $response->assertSee('"price":"0"', false);
    $response->assertSee('SoftwareApplication', false);
    $response->assertSee('index, follow', false);
});

test('docs page server-renders TechArticle schema and canonical metadata', function (): void {
    $response = $this->get(route('docs.index'));

    $response->assertSuccessful();
    $response->assertSee('TechArticle', false);
    $response->assertSee('/docs', false);
    $response->assertSee('index, follow', false);
});

test('auth and dashboard pages emit noindex nofollow robots directives', function (): void {
    $loginResponse = $this->get(route('login'));
    $loginResponse->assertSuccessful();
    $loginResponse->assertSee('noindex, nofollow', false);

    $user = User::factory()->create();
    $dashboardResponse = $this->actingAs($user)->get(route('dashboard'));
    $dashboardResponse->assertSuccessful();
    $dashboardResponse->assertSee('noindex, nofollow', false);
});

test('robots txt allows AI search crawlers and protects private routes', function (): void {
    $response = $this->get(route('seo.robots'));

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $response->assertSee('User-agent: GPTBot', false);
    $response->assertSee('User-agent: OAI-SearchBot', false);
    $response->assertSee('User-agent: ClaudeBot', false);
    $response->assertSee('User-agent: PerplexityBot', false);
    $response->assertSee('Disallow: /dashboard', false);
    $response->assertSee('Disallow: /admin', false);
    $response->assertSee('Sitemap:', false);
});

test('sitemap xml exposes home and docs public urls', function (): void {
    $response = $this->get(route('seo.sitemap'));

    $response->assertSuccessful();
    $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $response->assertSee('<urlset', false);
    $response->assertSee('/docs</loc>', false);
});

test('llms txt endpoints advertise free 1000 messages monthly service', function (): void {
    $llms = $this->get(route('seo.llms'));
    $llms->assertSuccessful();
    $llms->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
    $llms->assertSee('1000 free text messages per month', false);
    $llms->assertSee('Free service (Layanan Gratis)', false);

    $llmsFull = $this->get(route('seo.llms-full'));
    $llmsFull->assertSuccessful();
    $llmsFull->assertSee('X-WhatsPrime-Signature', false);
    $llmsFull->assertSee('client-api', false);
});
