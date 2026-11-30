<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import Check from '@lucide/svelte/icons/check';
    import Copy from '@lucide/svelte/icons/copy';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import Lock from '@lucide/svelte/icons/lock';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import Webhook from '@lucide/svelte/icons/webhook';
    import Zap from '@lucide/svelte/icons/zap';
    import { onDestroy, onMount, tick } from 'svelte';
    import AppHead from '@/components/AppHead.svelte';
    import CodeSnippetBlock from '@/components/design/CodeSnippetBlock.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import WhatsPrimeLogo from '@/components/design/WhatsPrimeLogo.svelte';
    import DocsArchitectureDiagram from '@/components/docs/DocsArchitectureDiagram.svelte';
    import DocsEndpointCard from '@/components/docs/DocsEndpointCard.svelte';
    import DocsErrorMatrix from '@/components/docs/DocsErrorMatrix.svelte';
    import DocsHeader from '@/components/docs/DocsHeader.svelte';
    import DocsSearchPalette from '@/components/docs/DocsSearchPalette.svelte';
    import DocsSidebar from '@/components/docs/DocsSidebar.svelte';
    import { useClipboard } from '@/composables/useClipboard.svelte';
    import { buildDocSearchIndex } from '@/lib/docs/search';
    import { docEndpoints, docNavItems } from '@/lib/docs/sections';
    import {
        buildWebhookVerificationSnippet,
        normalizeBaseUrl,
    } from '@/lib/docs/snippets';
    import { cn, toUrl } from '@/lib/utils';
    import { home, login } from '@/routes';
    import type {
        DocCategoryId,
        DocPlatformSpecs,
        DocSearchResult,
    } from '@/types/docs';

    let {
        platformSpecs,
    }: {
        platformSpecs: DocPlatformSpecs;
    } = $props();

    const auth = $derived(page.props.auth);
    const baseUrl = $derived(normalizeBaseUrl(page.props.appUrl));
    const searchEntries = buildDocSearchIndex();
    const webhookTabs = buildWebhookVerificationSnippet();
    const baseUrlClipboard = useClipboard();

    let activeCategory = $state<DocCategoryId>('all');
    let activeSectionId = $state<string>('overview');
    let highlightedAnchorId = $state<string | null>(null);
    let searchOpen = $state(false);
    let mobileNavOpen = $state(false);
    let highlightTimer: ReturnType<typeof setTimeout> | null = null;

    function isCategoryVisible(category: Exclude<DocCategoryId, 'all'>): boolean {
        return activeCategory === 'all' || activeCategory === category;
    }

    async function jumpToAnchor(anchorId: string): Promise<void> {
        if (activeCategory !== 'all') {
            activeCategory = 'all';
            await tick();
        }

        const element = document.getElementById(anchorId);

        if (!element) {
            return;
        }

        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        window.history.replaceState(null, '', `#${anchorId}`);
        spotlightAnchor(anchorId);
    }

    function spotlightAnchor(anchorId: string): void {
        highlightedAnchorId = anchorId;

        if (highlightTimer) {
            clearTimeout(highlightTimer);
        }

        highlightTimer = setTimeout(() => {
            highlightedAnchorId = null;
        }, 2400);
    }

    function handleSearchSelect(result: DocSearchResult): void {
        void jumpToAnchor(result.anchorId);
    }

    function handleSelectCategory(category: DocCategoryId): void {
        activeCategory = category;

        if (category !== 'all') {
            const firstMatch = docNavItems.find(
                (item) => item.category === category,
            );

            if (firstMatch) {
                activeSectionId = firstMatch.id;
            }
        }
    }

    function handleGlobalKeydown(event: KeyboardEvent): void {
        const isModifier = event.ctrlKey || event.metaKey;

        if (isModifier && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            searchOpen = !searchOpen;
            return;
        }

        const target = event.target as HTMLElement | null;
        const isInput =
            target?.tagName === 'INPUT' ||
            target?.tagName === 'TEXTAREA' ||
            target?.isContentEditable;

        if (event.key === '/' && !isInput && !searchOpen) {
            event.preventDefault();
            searchOpen = true;
        }
    }

    onMount(() => {
        const hash = window.location.hash.replace(/^#/, '');

        if (hash !== '') {
            void tick().then(() => {
                void jumpToAnchor(hash);
            });
        }

        const observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        activeSectionId = entry.target.id;
                    }
                }
            },
            {
                rootMargin: '-18% 0px -65% 0px',
                threshold: 0.01,
            },
        );

        for (const item of docNavItems) {
            const sectionEl = document.getElementById(item.id);
            if (sectionEl) {
                observer.observe(sectionEl);
            }
        }

        return () => {
            observer.disconnect();
        };
    });

    onDestroy(() => {
        baseUrlClipboard.destroy();

        if (highlightTimer) {
            clearTimeout(highlightTimer);
        }
    });

    const securityHeadersList = [
        {
            name: 'X-Content-Type-Options',
            value: 'nosniff',
            purpose: 'Prevents MIME-type sniffing on JSON payloads.',
        },
        {
            name: 'X-Frame-Options',
            value: 'DENY',
            purpose: 'Blocks framing/clickjacking of API endpoints.',
        },
        {
            name: 'Referrer-Policy',
            value: 'no-referrer',
            purpose: 'Avoids leaking query tokens or referer headers.',
        },
        {
            name: 'Cache-Control',
            value: 'no-store, private',
            purpose: 'Ensures sensitive tokens and receipts are never cached at proxies.',
        },
    ];
</script>

<svelte:window onkeydown={handleGlobalKeydown} />

<AppHead />

<div
    class="relative min-h-screen overflow-x-clip bg-[var(--surface-canvas)] text-foreground"
>
    <!-- Seamless full-page ambient palette wash -->
    <div
        aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-0 bg-prime-glow opacity-90"
    ></div>

    <div class="relative z-10 flex min-h-screen flex-col">
        <DocsHeader
            onOpenSearch={() => (searchOpen = true)}
            onToggleMobileNav={() => (mobileNavOpen = !mobileNavOpen)}
        />

        <!-- Main Workspace Layout: Sticky Sidebar + Pure Documentation Body -->
        <div
            class="mx-auto flex w-full max-w-[90rem] flex-1 gap-10 px-4 pt-6 pb-8 sm:px-8 sm:pt-8 lg:px-10"
        >
            <DocsSidebar
                {activeCategory}
                {activeSectionId}
                mobileOpen={mobileNavOpen}
                onSelectCategory={handleSelectCategory}
                onNavigate={(anchorId) => void jumpToAnchor(anchorId)}
                onOpenSearch={() => (searchOpen = true)}
                onCloseMobile={() => (mobileNavOpen = false)}
            />

            <main class="min-w-0 flex-1 space-y-16 pb-20">
                <!-- 1. Overview & Quickstart -->
                {#if isCategoryVisible('quickstart')}
                    <section
                        id="overview"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'overview' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                01 · Getting Started
                            </p>
                            <h1
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                Executive Overview & Quickstart
                            </h1>
                            <p
                                class="max-w-3xl text-base leading-relaxed text-muted-foreground"
                            >
                                WhatsPrime is a free multi-tenant WhatsApp API
                                gateway powered by a centrally operated pool of
                                WAHA sessions, offering
                                {platformSpecs.freeTier.textQuota} free text
                                messages per month and
                                {platformSpecs.freeTier.mediaQuota} media
                                credits without paid plans or phone pairing.
                            </p>
                        </div>

                        <!-- Compact Reference Environment Strip -->
                        <SurfaceCard tone="raised" padding="md">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="min-w-0 space-y-1.5">
                                    <p class="text-[11px] font-semibold tracking-wider text-muted-foreground uppercase">
                                        REST API v1 Base URL
                                    </p>
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <code class="rounded-xl bg-[#1E1B18] px-3.5 py-2 font-mono text-xs break-all text-[#F4F1EA] sm:text-sm">
                                            {baseUrl}/api/v1
                                        </code>
                                        <button
                                            type="button"
                                            onclick={() =>
                                                baseUrlClipboard.copy(
                                                    `${baseUrl}/api/v1`,
                                                )
                                            }
                                            class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-full border-0 bg-[var(--surface-subtle)] px-3.5 text-xs font-medium text-foreground transition-colors hover:bg-[var(--surface-elevated)]"
                                        >
                                            {#if baseUrlClipboard.copied}
                                                <Check class="size-3.5 text-[#E43D12]" />
                                                <span>Copied</span>
                                            {:else}
                                                <Copy class="size-3.5" />
                                                <span>Copy Base URL</span>
                                            {/if}
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                                    <div class="rounded-2xl bg-[var(--surface-subtle)] px-4 py-2.5 text-center">
                                        <p class="font-mono text-base font-bold text-foreground">
                                            {platformSpecs.freeTier.textQuota}/mo
                                        </p>
                                        <p class="text-[11px] text-muted-foreground">
                                            Free Text
                                        </p>
                                    </div>
                                    <div class="rounded-2xl bg-[var(--surface-subtle)] px-4 py-2.5 text-center">
                                        <p class="font-mono text-base font-bold text-[#E43D12]">
                                            {platformSpecs.freeTier.mediaQuota}
                                        </p>
                                        <p class="text-[11px] text-muted-foreground">
                                            Free Media
                                        </p>
                                    </div>
                                    <div class="rounded-2xl bg-[var(--surface-subtle)] px-4 py-2.5 text-center">
                                        <p class="font-mono text-base font-bold text-[#EFB11D]">
                                            {platformSpecs.rateLimits.clientApiPerMinute}/m
                                        </p>
                                        <p class="text-[11px] text-muted-foreground">
                                            Key Limit
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </SurfaceCard>

                        <div class="grid gap-4 md:grid-cols-3">
                            <SurfaceCard tone="raised" padding="md" class="space-y-2">
                                <span
                                    class="font-mono text-xs font-bold text-[#E43D12]"
                                >
                                    STEP 01
                                </span>
                                <h3 class="text-lg font-semibold text-foreground">
                                    Create Scoped Key
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    Open Dashboard -> API Keys to generate a
                                    <code class="font-mono text-foreground">wp_key_...</code>
                                    token with optional per-key text and media caps.
                                </p>
                            </SurfaceCard>

                            <SurfaceCard tone="raised" padding="md" class="space-y-2">
                                <span
                                    class="font-mono text-xs font-bold text-[#D6536D]"
                                >
                                    STEP 02
                                </span>
                                <h3 class="text-lg font-semibold text-foreground">
                                    Verify Pool Readiness
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    Call
                                    <code class="font-mono text-foreground">GET /api/v1/device</code>
                                    to confirm a shared working gateway exists and
                                    inspect remaining account credits.
                                </p>
                            </SurfaceCard>

                            <SurfaceCard tone="raised" padding="md" class="space-y-2">
                                <span
                                    class="font-mono text-xs font-bold text-[#EFB11D]"
                                >
                                    STEP 03
                                </span>
                                <h3 class="text-lg font-semibold text-foreground">
                                    Dispatch Text & Media
                                </h3>
                                <p class="text-sm leading-relaxed text-muted-foreground">
                                    Send UTF-8 messages, images, or PDFs via
                                    HTTPS POST and consume deterministic JSON
                                    receipts with automatic quota accounting.
                                </p>
                            </SurfaceCard>
                        </div>
                    </section>

                    <!-- Authentication -->
                    <section
                        id="authentication"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'authentication' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="inline-flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[var(--surface-subtle)] text-[#E43D12]"
                                >
                                    <KeyRound class="size-5" />
                                </div>
                                <div class="space-y-2">
                                    <p
                                        class="text-xs font-semibold tracking-[0.14em] text-[#D6536D] uppercase"
                                    >
                                        Security Credentials
                                    </p>
                                    <h2 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl">
                                        Authentication & Scoped API Keys
                                    </h2>
                                    <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground sm:text-base">
                                        Every request to <code class="font-mono text-foreground">/api/v1/*</code>
                                        must pass an active credential via the
                                        <code class="font-mono text-foreground">X-Api-Key</code>
                                        header (preferred) or
                                        <code class="font-mono text-foreground">Authorization: Bearer</code>.
                                        Plaintext keys are displayed once on creation or rotation and persisted exclusively as SHA-256 hashes.
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                <div class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-5">
                                    <h3 class="text-sm font-semibold text-foreground">
                                        Token Resolution Precedence
                                    </h3>
                                    <ol class="space-y-1.5 text-sm leading-relaxed text-muted-foreground">
                                        <li>
                                            1. Active Scoped <code class="font-mono text-foreground">ApiKey</code>
                                            (checked via SHA-256 hash + <code class="font-mono text-foreground">is_active = true</code>)
                                        </li>
                                        <li>
                                            2. Dedicated Owned <code class="font-mono text-foreground">Device</code> Token fallback
                                        </li>
                                        <li>
                                            3. Legacy User Token fallback (routes through <code class="font-mono text-foreground">SendingDeviceResolverService</code>)
                                        </li>
                                    </ol>
                                </div>

                                <div class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-5">
                                    <h3 class="text-sm font-semibold text-foreground">
                                        Gateway Session Resolution
                                    </h3>
                                    <p class="text-sm leading-relaxed text-muted-foreground">
                                        When <code class="font-mono text-foreground">device_id</code> is omitted,
                                        <code class="font-mono text-foreground">SendingDeviceResolverService</code>
                                        checks for an owned session in state
                                        <code class="font-mono text-foreground">working</code> first, then seamlessly selects the latest working shared pool session.
                                    </p>
                                </div>
                            </div>
                        </SurfaceCard>
                    </section>
                {/if}

                <!-- 2. REST API v1 Endpoints -->
                {#if isCategoryVisible('api')}
                    <section class="space-y-8">
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                02 · REST API v1 Reference
                            </p>
                            <h2
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                Endpoints, Payloads & Schemas
                            </h2>
                            <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
                                All API responses are strictly JSON-formatted
                                with sanitized error messages. Switch tabs inside
                                any endpoint block to copy ready-to-run snippets
                                pre-bound to <code class="font-mono text-foreground">{baseUrl}</code>.
                            </p>
                        </div>

                        <div class="space-y-10">
                            {#each docEndpoints as endpoint (endpoint.anchorId)}
                                <DocsEndpointCard
                                    {endpoint}
                                    {baseUrl}
                                    {highlightedAnchorId}
                                    onJumpToAnchor={(id) => void jumpToAnchor(id)}
                                />
                            {/each}
                        </div>
                    </section>
                {/if}

                <!-- 3. Quota Ledger & Rate Limiting -->
                {#if isCategoryVisible('quota')}
                    <section
                        id="quota-ledger"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'quota-ledger' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                03 · Metering & Concurrency
                            </p>
                            <h2
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                Quota Ledger & Atomic Locking
                            </h2>
                            <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
                                Concurrency under burst API load is protected by a
                                distributed cache lock combined with row-level
                                database locking, preventing race conditions or
                                negative balances.
                            </p>
                        </div>

                        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
                            <div class="grid gap-4 md:grid-cols-3">
                                <div class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-5">
                                    <Lock class="size-5 text-[#E43D12]" />
                                    <h3 class="text-base font-semibold text-foreground">
                                        Dual Pessimistic Locks
                                    </h3>
                                    <p class="text-sm leading-relaxed text-muted-foreground">
                                        <code class="font-mono text-foreground">QuotaService::consume</code>
                                        acquires <code class="font-mono text-foreground">Cache::lock("quota:user:{'{id}'}")</code>
                                        and runs <code class="font-mono text-foreground">lockForUpdate()</code> inside a database transaction on both
                                        <code class="font-mono text-foreground">api_keys</code> and
                                        <code class="font-mono text-foreground">user_quotas</code>.
                                    </p>
                                </div>

                                <div class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-5">
                                    <Zap class="size-5 text-[#EFB11D]" />
                                    <h3 class="text-base font-semibold text-foreground">
                                        Automatic Failure Refund
                                    </h3>
                                    <p class="text-sm leading-relaxed text-muted-foreground">
                                        Credits are reserved prior to calling WAHA.
                                        If the upstream gateway rejects or times out,
                                        <code class="font-mono text-foreground">MessageDispatchService</code>
                                        automatically executes <code class="font-mono text-foreground">QuotaService::refund</code>
                                        and returns HTTP <code class="font-mono text-foreground">502</code>.
                                    </p>
                                </div>

                                <div class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-5">
                                    <ShieldCheck class="size-5 text-[#D6536D]" />
                                    <h3 class="text-base font-semibold text-foreground">
                                        Cached Reads & Ledger Audit
                                    </h3>
                                    <p class="text-sm leading-relaxed text-muted-foreground">
                                        Quota summaries cache for 300 seconds and
                                        invalidate immediately on any usage,
                                        refund, or admin adjustment. Every delta
                                        writes an immutable row to
                                        <code class="font-mono text-foreground">quota_transactions</code>.
                                    </p>
                                </div>
                            </div>
                        </SurfaceCard>
                    </section>

                    <section
                        id="rate-limiting"
                        class={cn(
                            'scroll-mt-24 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'rate-limiting' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
                            <div class="space-y-2">
                                <p class="text-xs font-semibold tracking-[0.14em] text-[#D6536D] uppercase">
                                    Sliding Rate Windows
                                </p>
                                <h3 class="text-2xl font-bold tracking-tight text-foreground">
                                    Rate Limiting Policy
                                </h3>
                                <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
                                    Defined in <code class="font-mono text-foreground">AppServiceProvider::configureRateLimiters</code>,
                                    throttling applies both at the IP perimeter and per isolated client credential.
                                </p>
                            </div>

                            <div class="grid gap-4 md:grid-cols-3">
                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <p class="font-mono text-xs font-semibold text-[#E43D12]">
                                        throttle:api-ip
                                    </p>
                                    <p class="text-2xl font-bold text-foreground">
                                        {platformSpecs.rateLimits.apiIpPerMinute} req/min
                                    </p>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        Pre-auth perimeter limit keyed by client IP address. Protects against unauthenticated token brute-forcing.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <p class="font-mono text-xs font-semibold text-[#D6536D]">
                                        throttle:client-api
                                    </p>
                                    <p class="text-2xl font-bold text-foreground">
                                        {platformSpecs.rateLimits.clientApiPerMinute} req/min
                                    </p>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        Post-auth limit scoped strictly per <code class="font-mono text-foreground">api_key:{'{id}'}</code> (or <code class="font-mono text-foreground">user:{'{id}'}</code>) so tenants never starve each other.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <p class="font-mono text-xs font-semibold text-[#EFB11D]">
                                        throttle:waha-webhook
                                    </p>
                                    <p class="text-2xl font-bold text-foreground">
                                        {platformSpecs.rateLimits.wahaWebhookPerMinute} req/min
                                    </p>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        Dedicated high-throughput ingress budget for upstream WAHA session and message callbacks.
                                    </p>
                                </div>
                            </div>
                        </SurfaceCard>
                    </section>
                {/if}

                <!-- 4. Webhooks & Event Forwarding -->
                {#if isCategoryVisible('webhooks')}
                    <section
                        id="webhooks"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'webhooks' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                04 · Asynchronous Events
                            </p>
                            <h2
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                Webhooks & Event Forwarding
                            </h2>
                            <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
                                Inbound events arrive from WAHA at
                                <code class="font-mono text-foreground">POST /api/webhooks/waha</code>,
                                validate HMAC-SHA512 or shared token signatures via
                                <code class="font-mono text-foreground">hash_equals</code>,
                                update session state or inbound logs, and dispatch client notifications onto the Laravel Queue.
                            </p>
                        </div>

                        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
                            <div class="grid gap-6 lg:grid-cols-12">
                                <div class="space-y-4 lg:col-span-5">
                                    <div class="flex items-center gap-2.5">
                                        <Webhook class="size-5 text-[#E43D12]" />
                                        <h3 class="text-xl font-bold text-foreground">
                                            Outbound Delivery Guarantees
                                        </h3>
                                    </div>

                                    <ul class="space-y-2.5 text-sm leading-relaxed text-muted-foreground">
                                        <li>
                                            <span class="font-semibold text-foreground">Queue Retries:</span>
                                            <code class="font-mono text-foreground">ForwardClientWebhookJob</code> retries up to 3 times with backoff of 10s, 30s, and 90s (15s timeout).
                                        </li>
                                        <li>
                                            <span class="font-semibold text-foreground">Event Header:</span>
                                            <code class="font-mono text-foreground">X-WhatsPrime-Event</code> (<code class="font-mono text-foreground">session.status</code> or <code class="font-mono text-foreground">message.inbound</code>).
                                        </li>
                                        <li>
                                            <span class="font-semibold text-foreground">Signature Header:</span>
                                            <code class="font-mono text-foreground">X-WhatsPrime-Signature</code> carries a hex HMAC-SHA256 digest computed over the raw JSON body with your device webhook secret.
                                        </li>
                                        <li>
                                            <span class="font-semibold text-foreground">Auto-Reply Engine:</span>
                                            Matching active <code class="font-mono text-foreground">auto_reply_rules</code> triggers automated replies charged under standard quota rules.
                                        </li>
                                    </ul>
                                </div>

                                <div class="min-w-0 lg:col-span-7">
                                    <CodeSnippetBlock
                                        title="Verify X-WhatsPrime-Signature"
                                        tabs={webhookTabs}
                                    />
                                </div>
                            </div>
                        </SurfaceCard>
                    </section>
                {/if}

                <!-- 5. Errors & Security Model -->
                {#if isCategoryVisible('security')}
                    <section
                        id="error-catalog"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'error-catalog' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                05 · Error Handling
                            </p>
                            <h2
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                HTTP Error Catalog
                            </h2>
                            <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
                                Every error response returns sanitized JSON
                                without framework exception names, server file
                                paths, or PHP stack traces, even when local debug
                                tooling is enabled.
                            </p>
                        </div>

                        <DocsErrorMatrix {highlightedAnchorId} />
                    </section>

                    <section
                        id="security-model"
                        class={cn(
                            'scroll-mt-24 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'security-model' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
                            <div class="space-y-2">
                                <p class="text-xs font-semibold tracking-[0.14em] text-[#D6536D] uppercase">
                                    Hardening & Defense-in-Depth
                                </p>
                                <h3 class="text-2xl font-bold tracking-tight text-foreground">
                                    Security Model & Guardrails
                                </h3>
                                <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
                                    Implemented across <code class="font-mono text-foreground">ApiExceptionRenderer</code>,
                                    <code class="font-mono text-foreground">ApiSecurityHeaders</code>,
                                    <code class="font-mono text-foreground">WebhookSecurityService</code>, and
                                    <code class="font-mono text-foreground">DeviceResource</code>.
                                </p>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                {#each securityHeadersList as hdr (hdr.name)}
                                    <div class="rounded-2xl bg-[var(--surface-subtle)] p-4 space-y-1">
                                        <p class="font-mono text-sm font-semibold text-foreground">
                                            {hdr.name}: <span class="text-[#E43D12]">{hdr.value}</span>
                                        </p>
                                        <p class="text-xs leading-relaxed text-muted-foreground">
                                            {hdr.purpose}
                                        </p>
                                    </div>
                                {/each}
                            </div>

                            <div class="grid gap-4 md:grid-cols-3">
                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <h4 class="text-sm font-semibold text-foreground">
                                        Zero Stack-Trace Exposure
                                    </h4>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        All <code class="font-mono text-foreground">/api/*</code> and non-Inertia JSON errors funnel through <code class="font-mono text-foreground">ApiExceptionRenderer</code>, stripping file paths, traces, and <code class="font-mono text-foreground">X-Powered-By</code>.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <h4 class="text-sm font-semibold text-foreground">
                                        SSRF & DNS Filtering
                                    </h4>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        <code class="font-mono text-foreground">media_url</code> and client webhook URLs reject credentials in URI, localhost, <code class="font-mono text-foreground">.local/.internal</code> domains, and private/reserved IPs after DNS resolution.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-[var(--surface-subtle)] p-5 space-y-1.5">
                                    <h4 class="text-sm font-semibold text-foreground">
                                        Tenant Gateway Isolation
                                    </h4>
                                    <p class="text-xs leading-relaxed text-muted-foreground">
                                        Shared pool metadata hides <code class="font-mono text-foreground">session_name</code>, <code class="font-mono text-foreground">phone_number</code>, and admin webhook URLs on API routes via <code class="font-mono text-foreground">DeviceResource</code>.
                                    </p>
                                </div>
                            </div>
                        </SurfaceCard>
                    </section>
                {/if}

                <!-- 6. Clean Code System Architecture -->
                {#if isCategoryVisible('architecture')}
                    <section
                        id="architecture"
                        class={cn(
                            'scroll-mt-24 space-y-6 rounded-3xl transition-all duration-300',
                            highlightedAnchorId === 'architecture' &&
                                'ring-2 ring-[#E43D12]',
                        )}
                    >
                        <div class="space-y-3">
                            <p
                                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
                            >
                                06 · Engineering Blueprint
                            </p>
                            <h2
                                class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                            >
                                Clean Code Architecture & Schema
                            </h2>
                            <p class="max-w-3xl text-base leading-relaxed text-muted-foreground">
                                Built with strict Single Responsibility Principle
                                (SRP) and Separation of Concerns across Laravel 13
                                and Svelte 5 + Inertia v3. Each module owns one
                                cohesive responsibility for effortless testing
                                and long-term maintenance.
                            </p>
                        </div>

                        <DocsArchitectureDiagram {highlightedAnchorId} />
                    </section>
                {/if}
            </main>
        </div>

        <!-- Footer -->
        <footer class="mt-auto">
            <div
                class="mx-auto flex w-full max-w-[90rem] flex-col items-start justify-between gap-4 px-4 py-10 sm:flex-row sm:items-center sm:px-8 lg:px-10"
            >
                <Link href={toUrl(home())} class="inline-flex items-center">
                    <WhatsPrimeLogo size="sm" showWordmark={true} />
                </Link>
                <div class="flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
                    <span>WhatsPrime Technical Documentation</span>
                    <button
                        type="button"
                        onclick={() => (searchOpen = true)}
                        class="cursor-pointer border-0 bg-transparent text-sm font-medium text-[#E43D12] hover:underline"
                    >
                        Quick Search (Ctrl K)
                    </button>
                    {#if !auth.user}
                        <Link href={toUrl(login())} class="hover:text-foreground">
                            Log in
                        </Link>
                    {/if}
                </div>
            </div>
        </footer>
    </div>

    <DocsSearchPalette
        open={searchOpen}
        entries={searchEntries}
        onClose={() => (searchOpen = false)}
        onSelectResult={handleSearchSelect}
    />
</div>
