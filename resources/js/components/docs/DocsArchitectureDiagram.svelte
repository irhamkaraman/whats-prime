<script lang="ts">
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Database from '@lucide/svelte/icons/database';
    import Layers from '@lucide/svelte/icons/layers';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import {
        architectureLayers,
        databaseEntities,
    } from '@/lib/docs/sections';
    import { cn } from '@/lib/utils';

    let {
        highlightedAnchorId = null,
    }: {
        highlightedAnchorId?: string | null;
    } = $props();

    const pipelineStages = [
        {
            step: '01',
            title: 'Edge & Throttle',
            detail: 'ApiSecurityHeaders + api-ip (120/min)',
            accent: '#E43D12',
        },
        {
            step: '02',
            title: 'Token & Device',
            detail: 'SHA-256 key lookup + client-api (60/min)',
            accent: '#D6536D',
        },
        {
            step: '03',
            title: 'Action & Lock',
            detail: 'QuotaService pessimistic lock + ledger usage',
            accent: '#EFB11D',
        },
        {
            step: '04',
            title: 'WAHA & Receipt',
            detail: 'WahaHttpGateway + auto-refund on failure',
            accent: '#FFA2B6',
        },
    ];
</script>

<div class="space-y-8">
    <!-- Visual Request Pipeline -->
    <SurfaceCard tone="raised" padding="lg" class="space-y-6">
        <div class="space-y-2">
            <p class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase">
                Execution Lifecycle
            </p>
            <h3 class="text-2xl font-bold tracking-tight text-foreground">
                End-to-End Message Dispatch Pipeline
            </h3>
            <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
                Every request flows through isolated single-responsibility
                boundaries: edge throttling, hashed key authentication, FormRequest
                validation, atomic quota reservation, and gateway transport.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            {#each pipelineStages as stage, idx (stage.step)}
                <div class="relative flex flex-col justify-between gap-3 rounded-2xl bg-[var(--surface-subtle)] p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span
                            class="font-mono text-xs font-bold tracking-wider"
                            style={`color: ${stage.accent}`}
                        >
                            STAGE {stage.step}
                        </span>
                        {#if idx < pipelineStages.length - 1}
                            <ArrowRight class="hidden size-4 text-muted-foreground xl:block" />
                        {/if}
                    </div>
                    <div class="space-y-1">
                        <p class="text-base font-semibold text-foreground">
                            {stage.title}
                        </p>
                        <p class="text-xs leading-relaxed text-muted-foreground">
                            {stage.detail}
                        </p>
                    </div>
                </div>
            {/each}
        </div>
    </SurfaceCard>

    <!-- Clean Code SRP Architecture Layers -->
    <div class="space-y-4">
        <div class="flex items-center gap-2.5">
            <Layers class="size-5 text-[#E43D12]" />
            <h3 class="text-xl font-bold tracking-tight text-foreground">
                Clean Code & SRP Layers (Laravel 13 Backend)
            </h3>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            {#each architectureLayers as item (item.anchorId)}
                {@const isSpotlight = highlightedAnchorId === item.anchorId}
                <div
                    id={item.anchorId}
                    class={cn(
                        'scroll-mt-24 rounded-3xl transition-all duration-300',
                        isSpotlight && 'ring-2 ring-[#E43D12]',
                    )}
                >
                    <SurfaceCard tone="raised" padding="md" class="h-full space-y-4">
                        <div class="space-y-1">
                            <p class="font-mono text-xs font-semibold text-[#D6536D]">
                                {item.namespace}
                            </p>
                            <h4 class="text-lg font-bold text-foreground">
                                {item.layer}
                            </h4>
                        </div>
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {item.responsibility}
                        </p>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            {#each item.keyFiles as file (file)}
                                <code class="rounded-xl bg-[var(--surface-subtle)] px-2.5 py-1 font-mono text-[11px] text-foreground">
                                    {file}
                                </code>
                            {/each}
                        </div>
                    </SurfaceCard>
                </div>
            {/each}
        </div>
    </div>

    <!-- PostgreSQL Data Model Overview -->
    <div class="space-y-4">
        <div class="flex items-center gap-2.5">
            <Database class="size-5 text-[#EFB11D]" />
            <h3 class="text-xl font-bold tracking-tight text-foreground">
                Relational Schema & Ledger Entities
            </h3>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            {#each databaseEntities as entity (entity.anchorId)}
                {@const isSpotlight = highlightedAnchorId === entity.anchorId}
                <div
                    id={entity.anchorId}
                    class={cn(
                        'scroll-mt-24 rounded-3xl transition-all duration-300',
                        isSpotlight && 'ring-2 ring-[#E43D12]',
                    )}
                >
                    <SurfaceCard tone="raised" padding="md" class="h-full space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <code class="font-mono text-sm font-bold text-[#E43D12]">
                                {entity.table}
                            </code>
                            <ShieldCheck class="size-4 text-muted-foreground" />
                        </div>
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {entity.purpose}
                        </p>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            {#each entity.keyColumns as col (col)}
                                <code class="rounded-lg bg-[var(--surface-subtle)] px-2 py-0.5 font-mono text-[11px] text-muted-foreground">
                                    {col}
                                </code>
                            {/each}
                        </div>
                    </SurfaceCard>
                </div>
            {/each}
        </div>
    </div>
</div>
