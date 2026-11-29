<script lang="ts">
    import Terminal from '@lucide/svelte/icons/terminal';
    import CodeSnippetBlock, {
        type CodeTab,
    } from '@/components/design/CodeSnippetBlock.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';

    const origin =
        typeof window !== 'undefined'
            ? window.location.origin
            : 'http://localhost:8000';

    const textSnippet = $derived(
        `curl -X POST ${origin}/api/v1/messages/text \\\n  -H "X-Api-Key: wp_key_..." \\\n  -H "Content-Type: application/json" \\\n  -d '{"to":"6281234567890","text":"Hello from WhatsPrime API"}'`,
    );

    const mediaSnippet = $derived(
        `curl -X POST ${origin}/api/v1/messages/media \\\n  -H "X-Api-Key: wp_key_..." \\\n  -H "Content-Type: application/json" \\\n  -d '{"to":"6281234567890","type":"image","media_url":"https://example.com/photo.jpg","caption":"Order confirmed"}'`,
    );

    const deviceSnippet = $derived(
        `curl -X GET ${origin}/api/v1/device \\\n  -H "X-Api-Key: wp_key_..."`,
    );

    const codeTabs: CodeTab[] = $derived([
        {
            id: 'text',
            label: 'Text API',
            code: textSnippet,
            language: 'bash',
        },
        {
            id: 'media',
            label: 'Media API',
            code: mediaSnippet,
            language: 'bash',
        },
        {
            id: 'device',
            label: 'Gateway',
            code: deviceSnippet,
            language: 'bash',
        },
    ]);
</script>

<SurfaceCard tone="raised" padding="lg" class="min-w-0 space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="space-y-2">
            <div class="flex items-center gap-2.5">
                <span
                    class="inline-flex size-9 shrink-0 items-center justify-center rounded-2xl bg-[#E43D12]/12 text-[#E43D12] dark:bg-[#E43D12]/20"
                >
                    <Terminal class="size-4" />
                </span>
                <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                    REST API Integration (/api/v1)
                </h2>
            </div>
            <p class="max-w-2xl text-sm leading-relaxed text-muted-foreground">
                Authenticate requests using your <code class="rounded-md bg-[var(--surface-subtle)] px-1.5 py-0.5 font-mono text-xs text-foreground">X-Api-Key: wp_key_...</code> header. Per-key limits and account quotas are enforced automatically on every request.
            </p>
        </div>

        <StatusPill label="REST v1 Ready" variant="accent" />
    </div>

    <div class="grid gap-3 sm:grid-cols-3">
        <SurfaceCard tone="subtle" padding="sm" class="min-w-0 space-y-1">
            <div class="font-mono text-xs font-semibold text-[#E43D12]">
                POST /api/v1/messages/text
            </div>
            <p class="text-xs text-muted-foreground">
                Send plain text messages (1 Text Quota)
            </p>
        </SurfaceCard>

        <SurfaceCard tone="subtle" padding="sm" class="min-w-0 space-y-1">
            <div class="font-mono text-xs font-semibold text-[#D6536D]">
                POST /api/v1/messages/media
            </div>
            <p class="text-xs text-muted-foreground">
                Send images or documents (1 Media Quota)
            </p>
        </SurfaceCard>

        <SurfaceCard tone="subtle" padding="sm" class="min-w-0 space-y-1">
            <div class="font-mono text-xs font-semibold text-[#9E7005] dark:text-[#EFB11D]">
                GET /api/v1/device
            </div>
            <p class="text-xs text-muted-foreground">
                Inspect shared gateway status and quota
            </p>
        </SurfaceCard>
    </div>

    <CodeSnippetBlock
        title="cURL Examples"
        tabs={codeTabs}
        copyLabel="Copy cURL"
        class="min-w-0"
    />
</SurfaceCard>
