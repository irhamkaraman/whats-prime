<script lang="ts">
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { docErrors } from '@/lib/docs/sections';
    import { cn } from '@/lib/utils';

    let {
        highlightedAnchorId = null,
    }: {
        highlightedAnchorId?: string | null;
    } = $props();
</script>

<div class="grid gap-4 md:grid-cols-2">
    {#each docErrors as item (item.anchorId)}
        {@const isSpotlight = highlightedAnchorId === item.anchorId}
        <article
            id={item.anchorId}
            class={cn(
                'scroll-mt-24 rounded-3xl transition-all duration-300',
                isSpotlight && 'ring-2 ring-[#E43D12]',
            )}
        >
            <SurfaceCard tone="raised" padding="md" class="h-full space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-mono text-xl font-bold text-[#E43D12]">
                        {item.status}
                    </span>
                    <span class="text-xs font-semibold tracking-wider text-muted-foreground uppercase">
                        {item.codeLabel}
                    </span>
                </div>

                <div class="rounded-2xl bg-[#1E1B18] px-4 py-3 font-mono text-xs text-[#F4F1EA]">
                    {`{"message": "${item.message}"}`}
                </div>

                <div class="space-y-2 text-sm leading-relaxed">
                    <p class="text-muted-foreground">
                        <span class="font-semibold text-foreground">Cause:</span>
                        {item.cause}
                    </p>
                    <p class="text-muted-foreground">
                        <span class="font-semibold text-foreground">Fix:</span>
                        {item.resolution}
                    </p>
                </div>
            </SurfaceCard>
        </article>
    {/each}
</div>
