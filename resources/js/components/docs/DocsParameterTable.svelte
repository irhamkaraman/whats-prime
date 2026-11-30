<script lang="ts">
    import { cn } from '@/lib/utils';
    import type { DocHeaderSpec, DocParamSpec } from '@/types/docs';

    let {
        title,
        params = [],
        headers = [],
        highlightedAnchorId = null,
    }: {
        title: string;
        params?: DocParamSpec[];
        headers?: DocHeaderSpec[];
        highlightedAnchorId?: string | null;
    } = $props();
</script>

<div class="space-y-3">
    <h4 class="text-xs font-semibold tracking-[0.14em] text-muted-foreground uppercase">
        {title}
    </h4>

    {#if headers.length > 0}
        <div class="space-y-2">
            {#each headers as header (header.name)}
                <div
                    class="grid gap-2 rounded-2xl bg-[var(--surface-subtle)] p-4 sm:grid-cols-12 sm:items-start sm:gap-4"
                >
                    <div class="space-y-1 sm:col-span-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <code class="font-mono text-sm font-semibold text-foreground">
                                {header.name}
                            </code>
                            <span
                                class={cn(
                                    'text-[11px] font-semibold uppercase',
                                    header.required
                                        ? 'text-[#E43D12]'
                                        : 'text-muted-foreground',
                                )}
                            >
                                {header.required ? 'Required' : 'Optional'}
                            </span>
                        </div>
                        <p class="font-mono text-xs text-muted-foreground">
                            {header.example}
                        </p>
                    </div>
                    <p class="text-sm leading-relaxed text-muted-foreground sm:col-span-8">
                        {header.description}
                    </p>
                </div>
            {/each}
        </div>
    {/if}

    {#if params.length > 0}
        <div class="space-y-2">
            {#each params as param (param.anchorId)}
                {@const isSpotlight = highlightedAnchorId === param.anchorId}
                <div
                    id={param.anchorId}
                    class={cn(
                        'scroll-mt-28 grid gap-2 rounded-2xl bg-[var(--surface-subtle)] p-4 transition-all duration-300 sm:grid-cols-12 sm:items-start sm:gap-4',
                        isSpotlight && 'ring-2 ring-[#E43D12] bg-[var(--surface-elevated)]',
                    )}
                >
                    <div class="space-y-1 sm:col-span-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <code class="font-mono text-sm font-semibold text-foreground">
                                {param.name}
                            </code>
                            <span
                                class={cn(
                                    'text-[11px] font-semibold uppercase',
                                    param.required
                                        ? 'text-[#E43D12]'
                                        : 'text-muted-foreground',
                                )}
                            >
                                {param.required ? 'Required' : 'Optional'}
                            </span>
                        </div>
                        <p class="font-mono text-xs text-muted-foreground">
                            {param.type}
                        </p>
                    </div>

                    <div class="space-y-1.5 sm:col-span-8">
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {param.description}
                        </p>
                        <p class="font-mono text-xs text-[#D6536D]">
                            Rules: {param.rules}
                        </p>
                    </div>
                </div>
            {/each}
        </div>
    {/if}
</div>
