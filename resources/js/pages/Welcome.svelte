<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import Activity from '@lucide/svelte/icons/activity';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import FileCheck2 from '@lucide/svelte/icons/file-check-2';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import Layers from '@lucide/svelte/icons/layers';
    import Send from '@lucide/svelte/icons/send';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import Terminal from '@lucide/svelte/icons/terminal';
    import AppHead from '@/components/AppHead.svelte';
    import CodeSnippetBlock, {
        type CodeTab,
    } from '@/components/design/CodeSnippetBlock.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import ThemeToggle from '@/components/design/ThemeToggle.svelte';
    import WhatsPrimeLogo from '@/components/design/WhatsPrimeLogo.svelte';
    import GeoOverviewSection from '@/components/seo/GeoOverviewSection.svelte';
    import {
        motionHeroFloat,
        motionReveal,
        motionStagger,
        springPop,
    } from '@/lib/motion';
    import { cn, toUrl } from '@/lib/utils';
    import { dashboard, home, login, register } from '@/routes';
    import { index as docsIndex } from '@/routes/docs';

    type HeroPreviewMode = 'text' | 'media';

    const auth = $derived(page.props.auth);
    const appUrl = $derived.by(() => {
        const configured = page.props.appUrl;

        return typeof configured === 'string' && configured.length > 0
            ? configured.replace(/\/+$/, '')
            : 'http://localhost:8000';
    });

    let previewMode = $state<HeroPreviewMode>('text');

    const heroPreview = $derived(
        previewMode === 'text'
            ? {
                  endpoint: 'POST /api/v1/messages/text',
                  statusLabel: '201 Created',
                  payload: `{
  "to": "6281234567890",
  "text": "Order #4092 confirmed and ready for dispatch."
}`,
                  response: `{
  "data": {
    "status": "sent",
    "type": "text",
    "quota_charged": 1
  },
  "quota": {
    "text_remaining": 999,
    "media_remaining": 800
  }
}`,
                  chargedLabel: '1 Text Credit',
              }
            : {
                  endpoint: 'POST /api/v1/messages/media',
                  statusLabel: '201 Created',
                  payload: `{
  "to": "6281234567890",
  "type": "image",
  "media_url": "https://cdn.example.com/invoices/4092.png",
  "caption": "Receipt for order #4092"
}`,
                  response: `{
  "data": {
    "status": "sent",
    "type": "image",
    "quota_charged": 1
  },
  "quota": {
    "text_remaining": 999,
    "media_remaining": 799
  }
}`,
                  chargedLabel: '1 Media Credit',
              },
    );

    const apiTabs: CodeTab[] = $derived([
        {
            id: 'text',
            label: 'Text API',
            code: `curl -X POST ${appUrl}/api/v1/messages/text \\
  -H "Content-Type: application/json" \\
  -H "X-Api-Key: wp_key_..." \\
  -d '{"to":"6281234567890","text":"Hello from WhatsPrime API"}'`,
        },
        {
            id: 'media',
            label: 'Media API',
            code: `curl -X POST ${appUrl}/api/v1/messages/media \\
  -H "Content-Type: application/json" \\
  -H "X-Api-Key: wp_key_..." \\
  -d '{"to":"6281234567890","type":"document","media_url":"https://example.com/invoice.pdf","filename":"invoice.pdf"}'`,
        },
        {
            id: 'status',
            label: 'Gateway',
            code: `curl -X GET ${appUrl}/api/v1/device \\
  -H "X-Api-Key: wp_key_..."`,
        },
    ]);

    const capabilities = [
        {
            title: 'Shared WhatsApp Gateway',
            description:
                'Connect straight into a centrally operated messaging gateway. No personal phone pairing, QR juggling, or session maintenance required.',
            accent: 'vermilion',
            icon: Layers,
        },
        {
            title: 'API Keys with Per-Key Quotas',
            description:
                'Issue dedicated wp_key_... credentials for every environment or service with independent text and media caps, instant rotation, and one-click disable.',
            accent: 'rose',
            icon: KeyRound,
        },
        {
            title: 'Quick Send & REST /api/v1',
            description:
                'Dispatch text, images, and PDF documents directly from your console or integrate cleanly via predictable JSON REST endpoints.',
            accent: 'gold',
            icon: Send,
        },
        {
            title: 'Real-Time Message Logs & Quota Ledger',
            description:
                'Inspect outbound and inbound traffic by type or direction alongside an auditable ledger tracking every credit deduction and adjustment.',
            accent: 'pink',
            icon: Activity,
        },
    ] as const;

    const workflowSteps = [
        {
            step: '01',
            title: 'Create a scoped API key',
            description:
                'Generate a wp_key_... credential in seconds and optionally cap its text and media quota limits.',
            icon: ShieldCheck,
        },
        {
            step: '02',
            title: 'Call /api/v1 or Quick Send',
            description:
                'Authenticate with X-Api-Key and deliver plain text, images, or documents through the active shared gateway.',
            icon: Terminal,
        },
        {
            step: '03',
            title: 'Verify logs & quota ledger',
            description:
                'Monitor delivery state and credit balances in real time without touching gateway infrastructure.',
            icon: FileCheck2,
        },
    ];
</script>

<AppHead />

<div
    class="bg-background text-foreground relative min-h-svh overflow-x-clip"
>
    <!-- Seamless Full-Page Atmospheric Gradient Canvas -->
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-0 overflow-hidden"
    >
        <div
            class="bg-prime-glow absolute inset-x-0 top-0 h-[68rem] [mask-image:linear-gradient(to_bottom,black_0%,black_58%,transparent_100%)]"
        ></div>

        <div
            class="absolute -top-44 -left-32 size-[36rem] rounded-full bg-linear-to-br from-[#E43D12]/16 via-[#D6536D]/10 to-transparent blur-[110px] dark:from-[#E43D12]/20 dark:via-[#D6536D]/12"
            use:motionHeroFloat={{ y: 14, duration: 9 }}
        ></div>

        <div
            class="absolute top-12 -right-36 size-[34rem] rounded-full bg-linear-to-bl from-[#D6536D]/14 via-[#FFA2B6]/12 to-transparent blur-[115px] dark:from-[#D6536D]/18 dark:via-[#FFA2B6]/10"
            use:motionHeroFloat={{ y: 12, duration: 11 }}
        ></div>

        <div
            class="absolute top-[28rem] left-[38%] size-[32rem] -translate-x-1/2 rounded-full bg-radial from-[#EFB11D]/12 via-[#FFA2B6]/6 to-transparent blur-[120px] dark:from-[#EFB11D]/14 dark:via-[#E43D12]/6"
            use:motionHeroFloat={{ y: 10, duration: 10 }}
        ></div>

        <div
            class="absolute top-[64rem] -left-24 size-[34rem] rounded-full bg-radial from-[#FFA2B6]/14 via-[#D6536D]/6 to-transparent blur-[120px] dark:from-[#D6536D]/12 dark:via-[#E43D12]/5"
        ></div>

        <div
            class="absolute right-0 bottom-20 size-[34rem] rounded-full bg-radial from-[#EFB11D]/12 via-[#E43D12]/6 to-transparent blur-[120px] dark:from-[#E43D12]/12 dark:via-[#EFB11D]/6"
        ></div>
    </div>

    <header class="relative z-10">
        <div
            class="mx-auto flex w-full max-w-7xl items-center justify-between gap-3 px-4 py-5 sm:px-8 sm:py-6 lg:px-12"
        >
            <Link
                href={toUrl(home())}
                class="inline-flex shrink-0 items-center rounded-2xl p-1 transition-opacity hover:opacity-85"
            >
                <WhatsPrimeLogo size="sm" showWordmark={true} />
            </Link>

            <nav
                aria-label="Primary"
                class="flex shrink-0 items-center gap-2 sm:gap-3"
            >
                <Link
                    href={toUrl(docsIndex())}
                    class="inline-flex h-10 items-center rounded-full px-3 text-xs font-semibold whitespace-nowrap text-muted-foreground transition-colors hover:bg-[var(--surface-subtle)] hover:text-foreground sm:h-11 sm:px-4 sm:text-sm"
                >
                    Docs
                </Link>

                <ThemeToggle compact />

                {#if auth.user}
                    <Link
                        href={toUrl(dashboard())}
                        class="inline-flex h-10 items-center gap-2 rounded-full bg-primary px-4 text-xs font-semibold whitespace-nowrap text-primary-foreground transition-colors hover:bg-primary/90 sm:h-11 sm:px-6 sm:text-sm"
                    >
                        <span>Dashboard</span>
                        <ArrowRight class="size-4" />
                    </Link>
                {:else}
                    <Link
                        href={toUrl(login())}
                        class="inline-flex h-10 items-center rounded-full bg-[var(--surface-subtle)] px-3.5 text-xs font-semibold whitespace-nowrap text-foreground transition-colors hover:bg-[var(--surface-elevated)] sm:h-11 sm:px-5 sm:text-sm"
                    >
                        Log in
                    </Link>
                    <Link
                        href={toUrl(register())}
                        class="inline-flex h-10 items-center rounded-full bg-primary px-4 text-xs font-semibold whitespace-nowrap text-primary-foreground transition-colors hover:bg-primary/90 sm:h-11 sm:px-6 sm:text-sm"
                    >
                        Register
                    </Link>
                {/if}
            </nav>
        </div>
    </header>

    <main class="relative z-10">
        <!-- Editorial Hero -->
        <section
            class="mx-auto max-w-7xl px-5 pt-10 pb-16 sm:px-8 sm:pt-16 sm:pb-24 lg:px-12 lg:pt-20 lg:pb-28"
        >
            <div
                class="grid items-center gap-12 lg:grid-cols-12 lg:gap-12"
            >
                <div class="space-y-8 lg:col-span-6" use:motionReveal={{ y: 22 }}>
                    <h1
                        class="text-[clamp(2.75rem,6vw,5.25rem)] leading-[1.03] font-bold tracking-[-0.03em] text-foreground"
                    >
                        WhatsApp delivery,
                        <span class="bg-prime-brand bg-clip-text text-transparent"
                            >ready on arrival.</span
                        >
                    </h1>

                    <p
                        class="max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg"
                    >
                        Send transactional alerts, media, and customer updates
                        through a managed shared gateway. Issue scoped API keys,
                        set per-key quotas, and audit every message in one clean
                        workspace.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        {#if auth.user}
                            <Link
                                href={toUrl(dashboard())}
                                class="inline-flex min-h-11 items-center gap-2.5 rounded-full bg-primary px-7 py-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                            >
                                <span>Open Dashboard</span>
                                <ArrowRight class="size-4" />
                            </Link>
                        {:else}
                            <Link
                                href={toUrl(register())}
                                class="inline-flex min-h-11 items-center gap-2.5 rounded-full bg-primary px-7 py-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                            >
                                <span>Start Building</span>
                                <ArrowRight class="size-4" />
                            </Link>
                            <Link
                                href={toUrl(login())}
                                class="inline-flex min-h-11 items-center rounded-full bg-[var(--surface-raised)] px-7 py-3 text-sm font-semibold text-foreground transition-colors hover:bg-[var(--surface-elevated)]"
                            >
                                Sign in
                            </Link>
                        {/if}

                        <a
                            href="#api-preview"
                            class="inline-flex min-h-11 items-center rounded-full px-4 py-3 text-sm font-semibold text-muted-foreground transition-colors hover:text-foreground"
                        >
                            Inspect REST /api/v1
                        </a>
                    </div>

                    <div
                        class="grid grid-cols-1 gap-3 pt-4 sm:grid-cols-3 sm:gap-6"
                    >
                        <div class="min-w-0 rounded-2xl bg-[var(--surface-raised)] p-4">
                            <p
                                class="text-xl font-bold tracking-tight text-foreground tabular-nums sm:text-3xl"
                            >
                                /api/v1
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                REST text & media
                            </p>
                        </div>
                        <div class="min-w-0 rounded-2xl bg-[var(--surface-raised)] p-4">
                            <p
                                class="text-xl font-bold tracking-tight text-[#E43D12] tabular-nums sm:text-3xl"
                            >
                                wp_key
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                Per-key quota caps
                            </p>
                        </div>
                        <div class="min-w-0 rounded-2xl bg-[var(--surface-raised)] p-4">
                            <p
                                class="text-xl font-bold tracking-tight text-[#D6536D] tabular-nums sm:text-3xl"
                            >
                                Live
                            </p>
                            <p class="mt-1 text-xs text-muted-foreground">
                                Logs & quota ledger
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Interactive Hero Showcase -->
                <div class="min-w-0 lg:col-span-6" use:springPop>
                    <SurfaceCard
                        tone="raised"
                        padding="lg"
                        class="space-y-6"
                    >
                            <div
                                class="flex flex-wrap items-center justify-between gap-3"
                            >
                                <span
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Shared Pool Preview
                                </span>

                                <div
                                    role="group"
                                    aria-label="Preview payload mode"
                                    class="inline-flex items-center gap-1 rounded-full bg-[var(--surface-subtle)] p-1"
                                >
                                    <button
                                        type="button"
                                        onclick={() => (previewMode = 'text')}
                                        aria-pressed={previewMode === 'text'}
                                        class={cn(
                                            'cursor-pointer rounded-full border-0 px-3.5 py-1.5 text-xs font-semibold transition-colors',
                                            previewMode === 'text'
                                                ? 'bg-[var(--surface-raised)] text-foreground'
                                                : 'text-muted-foreground hover:text-foreground',
                                        )}
                                    >
                                        Text
                                    </button>
                                    <button
                                        type="button"
                                        onclick={() => (previewMode = 'media')}
                                        aria-pressed={previewMode === 'media'}
                                        class={cn(
                                            'cursor-pointer rounded-full border-0 px-3.5 py-1.5 text-xs font-semibold transition-colors',
                                            previewMode === 'media'
                                                ? 'bg-[var(--surface-raised)] text-foreground'
                                                : 'text-muted-foreground hover:text-foreground',
                                        )}
                                    >
                                        Media
                                    </button>
                                </div>
                            </div>

                            <div
                                class="overflow-hidden rounded-2xl bg-[#1E1B18] text-[#F4F1EA]"
                            >
                                <div
                                    class="flex flex-wrap items-center justify-between gap-2 bg-[#272320] px-4 py-3 text-xs"
                                >
                                    <span class="font-mono font-medium text-[#FFA2B6]">
                                        {heroPreview.endpoint}
                                    </span>
                                    <span
                                        class="font-mono text-[11px] font-semibold text-[#EFB11D]"
                                    >
                                        X-Api-Key: wp_key_...
                                    </span>
                                </div>

                                <pre
                                    class="overflow-x-auto p-4 font-mono text-xs leading-relaxed text-[#F4F1EA] sm:p-5"
                                ><code>{heroPreview.payload}</code></pre>
                            </div>

                            <div
                                class="grid gap-4 sm:grid-cols-2"
                            >
                                <div
                                    class="rounded-2xl bg-[var(--surface-subtle)] p-4"
                                >
                                    <p
                                        class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                    >
                                        Response Status
                                    </p>
                                    <p
                                        class="mt-1.5 font-mono text-sm font-semibold text-emerald-700 dark:text-emerald-300"
                                    >
                                        {heroPreview.statusLabel}
                                    </p>
                                </div>
                                <div
                                    class="rounded-2xl bg-[var(--surface-subtle)] p-4"
                                >
                                    <p
                                        class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                    >
                                        Ledger Entry
                                    </p>
                                    <p
                                        class="mt-1.5 font-mono text-sm font-semibold text-foreground"
                                    >
                                        {heroPreview.chargedLabel}
                                    </p>
                                </div>
                            </div>

                            <div
                                class="overflow-hidden rounded-2xl bg-[var(--surface-subtle)] p-4"
                            >
                                <p
                                    class="mb-2 text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Live JSON Receipt
                                </p>
                                <pre
                                    class="overflow-x-auto font-mono text-xs leading-relaxed text-foreground"
                                ><code>{heroPreview.response}</code></pre>
                            </div>
                        </SurfaceCard>
                </div>
            </div>
        </section>

        <!-- Capabilities Bento Grid -->
        <section
            class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-24"
        >
            <div class="mb-12 max-w-2xl space-y-4" use:motionReveal={{ y: 18 }}>
                <p
                    class="text-xs font-semibold tracking-[0.16em] text-[#E43D12] uppercase"
                >
                    Architecture
                </p>
                <h2
                    class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl lg:text-5xl"
                >
                    Built for teams who ship, not babysit sessions.
                </h2>
                <p class="text-base leading-relaxed text-muted-foreground sm:text-lg">
                    Every client workspace operates behind strict gateway
                    isolation with transparent credit accounting.
                </p>
            </div>

            <div
                class="grid gap-6 md:grid-cols-2 lg:gap-8"
                use:motionStagger={{ delayStep: 0.08, y: 20 }}
            >
                {#each capabilities as item (item.title)}
                    {@const Icon = item.icon}
                    <SurfaceCard
                        tone="raised"
                        padding="lg"
                        class="flex flex-col justify-between gap-6"
                    >
                        <div class="flex items-start justify-start">
                            <span
                                class={cn(
                                    'inline-flex size-12 shrink-0 items-center justify-center rounded-2xl',
                                    item.accent === 'vermilion'
                                        ? 'bg-[#E43D12]/14 text-[#E43D12]'
                                        : item.accent === 'rose'
                                          ? 'bg-[#D6536D]/14 text-[#D6536D]'
                                          : item.accent === 'gold'
                                            ? 'bg-[#EFB11D]/20 text-[#9E7005] dark:text-[#EFB11D]'
                                            : 'bg-[#FFA2B6]/26 text-[#B83254] dark:text-[#FFA2B6]',
                                )}
                            >
                                <Icon class="size-6" />
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            <h3
                                class="text-xl font-bold tracking-tight text-foreground sm:text-2xl"
                            >
                                {item.title}
                            </h3>
                            <p
                                class="text-sm leading-relaxed text-muted-foreground sm:text-base"
                            >
                                {item.description}
                            </p>
                        </div>
                    </SurfaceCard>
                {/each}
            </div>
        </section>

        <!-- Developer Workflow & Interactive API Preview -->
        <section
            id="api-preview"
            class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20 lg:px-12 lg:py-24"
        >
            <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12">
                <div
                    class="space-y-8 lg:col-span-5"
                    use:motionReveal={{ y: 18 }}
                >
                    <div class="space-y-4">
                        <p
                            class="text-xs font-semibold tracking-[0.16em] text-[#D6536D] uppercase"
                        >
                            Developer Experience
                        </p>
                        <h2
                            class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                        >
                            From signup to first message in three steps.
                        </h2>
                        <p class="text-base leading-relaxed text-muted-foreground">
                            Use a single header authentication scheme across
                            every endpoint, with predictable JSON payloads and
                            instant quota visibility.
                        </p>
                    </div>

                    <div
                        class="space-y-4"
                        use:motionStagger={{ delayStep: 0.08, y: 16 }}
                    >
                        {#each workflowSteps as item (item.step)}
                            {@const StepIcon = item.icon}
                            <div
                                class="flex items-start gap-4 rounded-3xl bg-[var(--surface-raised)] p-5 sm:p-6"
                            >
                                <div
                                    class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[var(--surface-subtle)] text-[#E43D12]"
                                >
                                    <StepIcon class="size-5" />
                                </div>
                                <div class="space-y-1">
                                    <p
                                        class="font-mono text-xs font-semibold text-[#E43D12]"
                                    >
                                        STEP {item.step}
                                    </p>
                                    <h3
                                        class="text-base font-bold tracking-tight text-foreground"
                                    >
                                        {item.title}
                                    </h3>
                                    <p
                                        class="text-sm leading-relaxed text-muted-foreground"
                                    >
                                        {item.description}
                                    </p>
                                </div>
                            </div>
                        {/each}
                    </div>
                </div>

                <div
                    class="min-w-0 space-y-6 lg:col-span-7"
                    use:motionReveal={{ delay: 0.1, y: 20 }}
                >
                    <CodeSnippetBlock
                        title="REST /api/v1"
                        tabs={apiTabs}
                        copyLabel="Copy cURL"
                    />

                    <SurfaceCard tone="subtle" padding="md">
                        <div
                            class="grid gap-6 sm:grid-cols-2"
                        >
                            <div class="space-y-1.5">
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Authentication Header
                                </p>
                                <p class="font-mono text-sm font-semibold text-foreground">
                                    X-Api-Key: wp_key_...
                                </p>
                                <p class="text-xs leading-relaxed text-muted-foreground">
                                    Tokens are shown once on creation or
                                    rotation and stored securely hashed.
                                </p>
                            </div>
                            <div class="space-y-1.5">
                                <p
                                    class="text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                                >
                                    Minimal JSON Body
                                </p>
                                <p class="font-mono text-sm font-semibold text-foreground">
                                    {`{"to":"...","text":"..."}`}
                                </p>
                                <p class="text-xs leading-relaxed text-muted-foreground">
                                    Supports international phone formatting,
                                    quoted replies, images, and documents.
                                </p>
                            </div>
                        </div>
                    </SurfaceCard>
                </div>
            </div>
        </section>

        <GeoOverviewSection />

        <!-- Editorial Bottom CTA -->
        <section
            class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-20 lg:px-12"
            use:motionReveal={{ y: 20 }}
        >
            <SurfaceCard tone="gradient" padding="lg">
                <div
                    class="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center"
                >
                    <div class="max-w-2xl space-y-3">
                        <p
                            class="text-xs font-semibold tracking-[0.16em] text-[#E43D12] uppercase"
                        >
                            Ready to integrate
                        </p>
                        <h2
                            class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl lg:text-5xl"
                        >
                            Launch your WhatsApp messaging pipeline today.
                        </h2>
                        <p class="text-base leading-relaxed text-muted-foreground">
                            Create your workspace account, generate your first
                            API key, and dispatch messages in under two minutes.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        {#if auth.user}
                            <Link
                                href={toUrl(dashboard())}
                                class="inline-flex min-h-11 items-center gap-2.5 rounded-full bg-primary px-7 py-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                            >
                                <span>Go to Dashboard</span>
                                <ArrowRight class="size-4" />
                            </Link>
                        {:else}
                            <Link
                                href={toUrl(register())}
                                class="inline-flex min-h-11 items-center gap-2.5 rounded-full bg-primary px-7 py-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                            >
                                <span>Create free account</span>
                                <ArrowRight class="size-4" />
                            </Link>
                            <Link
                                href={toUrl(login())}
                                class="inline-flex min-h-11 items-center rounded-full bg-[var(--surface-raised)] px-6 py-3 text-sm font-semibold text-foreground transition-colors hover:bg-[var(--surface-elevated)]"
                            >
                                Log in
                            </Link>
                        {/if}
                    </div>
                </div>
            </SurfaceCard>
        </section>
    </main>

    <footer class="relative z-10">
        <div
            class="mx-auto flex w-full max-w-7xl flex-col items-start justify-between gap-4 px-5 py-10 sm:flex-row sm:items-center sm:px-8 lg:px-12"
        >
            <WhatsPrimeLogo size="sm" showWordmark={true} />
            <div class="flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
                <Link
                    href={toUrl(docsIndex())}
                    class="font-medium text-foreground transition-colors hover:text-[#E43D12]"
                >
                    Documentation
                </Link>
                <a
                    href="/llms.txt"
                    class="transition-colors hover:text-foreground"
                >
                    llms.txt
                </a>
                <a
                    href="/sitemap.xml"
                    class="transition-colors hover:text-foreground"
                >
                    Sitemap
                </a>
                <span>
                    WhatsPrime — Free Shared WhatsApp API Gateway (1,000 Free Messages/Month).
                </span>
            </div>
        </div>
    </footer>
</div>
