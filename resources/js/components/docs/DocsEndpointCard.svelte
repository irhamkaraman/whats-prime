<script lang="ts">
    import Check from '@lucide/svelte/icons/check';
    import Copy from '@lucide/svelte/icons/copy';
    import { onDestroy } from 'svelte';
    import CodeSnippetBlock from '@/components/design/CodeSnippetBlock.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import DocsParameterTable from '@/components/docs/DocsParameterTable.svelte';
    import { useClipboard } from '@/composables/useClipboard.svelte';
    import { buildEndpointCodeTabs } from '@/lib/docs/snippets';
    import { cn } from '@/lib/utils';
    import type { DocEndpointSpec } from '@/types/docs';

    let {
        endpoint,
        baseUrl,
        highlightedAnchorId = null,
        onJumpToAnchor,
    }: {
        endpoint: DocEndpointSpec;
        baseUrl: string;
        highlightedAnchorId?: string | null;
        onJumpToAnchor: (anchorId: string) => void;
    } = $props();

    const clipboard = useClipboard();
    let mediaExampleMode = $state<'url' | 'file'>('url');

    const fullEndpointUrl = $derived(`${baseUrl}${endpoint.path}`);
    const isSpotlight = $derived(highlightedAnchorId === endpoint.anchorId);

    const requestTabs = $derived.by(() => {
        if (endpoint.snippetKind === 'media-url' && mediaExampleMode === 'file') {
            return buildEndpointCodeTabs('media-file', baseUrl);
        }

        return buildEndpointCodeTabs(endpoint.snippetKind, baseUrl);
    });

    onDestroy(() => {
        clipboard.destroy();
    });
</script>

<article
    id={endpoint.anchorId}
    class={cn(
        'scroll-mt-24 rounded-3xl transition-all duration-300',
        isSpotlight && 'ring-2 ring-[#E43D12]',
    )}
>
    <SurfaceCard tone="raised" padding="lg" class="space-y-8">
        <!-- Endpoint Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <span
                        class={cn(
                            'font-mono text-xs font-bold tracking-wider uppercase',
                            endpoint.method === 'GET'
                                ? 'text-emerald-700 dark:text-emerald-300'
                                : 'text-[#E43D12]',
                        )}
                    >
                        {endpoint.method}
                    </span>
                    <code class="font-mono text-lg font-semibold break-all text-foreground sm:text-xl">
                        {endpoint.path}
                    </code>
                </div>

                <h3 class="text-2xl font-bold tracking-tight text-foreground">
                    {endpoint.title}
                </h3>

                <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground sm:text-base">
                    {endpoint.summary}
                </p>
            </div>

            <button
                type="button"
                onclick={() => clipboard.copy(fullEndpointUrl)}
                class="inline-flex h-10 shrink-0 cursor-pointer items-center gap-2 self-start rounded-full border-0 bg-[var(--surface-subtle)] px-4 text-xs font-semibold text-foreground transition-colors hover:bg-[var(--surface-elevated)]"
            >
                {#if clipboard.copied}
                    <Check class="size-3.5 text-[#E43D12]" />
                    <span>URL Copied</span>
                {:else}
                    <Copy class="size-3.5" />
                    <span>Copy Endpoint URL</span>
                {/if}
            </button>
        </div>

        <!-- Metadata Strip -->
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="rounded-2xl bg-[var(--surface-subtle)] p-4">
                <p class="text-[11px] font-semibold tracking-wider text-muted-foreground uppercase">
                    Authentication
                </p>
                <p class="mt-1 font-mono text-xs font-medium text-foreground">
                    {endpoint.authScheme}
                </p>
            </div>
            <div class="rounded-2xl bg-[var(--surface-subtle)] p-4">
                <p class="text-[11px] font-semibold tracking-wider text-muted-foreground uppercase">
                    Rate Limiting
                </p>
                <p class="mt-1 font-mono text-xs font-medium text-foreground">
                    {endpoint.rateLimitNote}
                </p>
            </div>
            <div class="rounded-2xl bg-[var(--surface-subtle)] p-4">
                <p class="text-[11px] font-semibold tracking-wider text-muted-foreground uppercase">
                    Content Type
                </p>
                <p class="mt-1 font-mono text-xs font-medium text-foreground">
                    {endpoint.contentType}
                </p>
            </div>
        </div>

        <!-- Headers & Parameters -->
        <DocsParameterTable
            title="Request Headers"
            headers={endpoint.headers}
        />

        {#if endpoint.params.length > 0}
            <DocsParameterTable
                title={endpoint.method === 'GET' ? 'Query Parameters' : 'Body Parameters'}
                params={endpoint.params}
                {highlightedAnchorId}
            />
        {/if}

        <!-- Multi-language Snippets & JSON Response -->
        <div class="grid gap-6 xl:grid-cols-12">
            <div class="min-w-0 space-y-3 xl:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-xs font-semibold tracking-[0.14em] text-muted-foreground uppercase">
                        Request Examples
                    </h4>
                    {#if endpoint.snippetKind === 'media-url'}
                        <div class="inline-flex items-center gap-1 rounded-full bg-[var(--surface-subtle)] p-1">
                            <button
                                type="button"
                                onclick={() => (mediaExampleMode = 'url')}
                                class={cn(
                                    'cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium transition-colors',
                                    mediaExampleMode === 'url'
                                        ? 'bg-[var(--surface-raised)] text-foreground'
                                        : 'text-muted-foreground hover:text-foreground',
                                )}
                            >
                                Public URL (JSON)
                            </button>
                            <button
                                type="button"
                                onclick={() => (mediaExampleMode = 'file')}
                                class={cn(
                                    'cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium transition-colors',
                                    mediaExampleMode === 'file'
                                        ? 'bg-[var(--surface-raised)] text-foreground'
                                        : 'text-muted-foreground hover:text-foreground',
                                )}
                            >
                                Binary Upload
                            </button>
                        </div>
                    {/if}
                </div>

                <CodeSnippetBlock
                    title={`${endpoint.method} ${endpoint.path}`}
                    tabs={requestTabs}
                />
            </div>

            <div class="min-w-0 space-y-3 xl:col-span-5">
                <h4 class="text-xs font-semibold tracking-[0.14em] text-muted-foreground uppercase">
                    Success Response ({endpoint.successStatus})
                </h4>
                <CodeSnippetBlock
                    title={`HTTP ${endpoint.successStatus}`}
                    code={endpoint.successResponseJson}
                    copyLabel="Copy JSON"
                />
            </div>
        </div>

        <!-- Jump Links to Potential Errors -->
        <div class="flex flex-wrap items-center gap-2 pt-1">
            <span class="mr-1 text-xs font-semibold tracking-wider text-muted-foreground uppercase">
                Possible Errors:
            </span>
            {#each endpoint.possibleErrors as statusCode (statusCode)}
                <button
                    type="button"
                    onclick={() => onJumpToAnchor(`error-${statusCode}`)}
                    class="cursor-pointer rounded-full border-0 bg-[var(--surface-subtle)] px-3 py-1 font-mono text-xs font-semibold text-[#D6536D] transition-colors hover:bg-[var(--surface-elevated)] hover:text-[#E43D12]"
                >
                    HTTP {statusCode}
                </button>
            {/each}
        </div>
    </SurfaceCard>
</article>
