<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        title,
        subtitle,
        eyebrow,
        actions,
        class: className = '',
    }: {
        title: string;
        subtitle?: string;
        eyebrow?: string;
        actions?: Snippet;
        class?: string;
    } = $props();
</script>

<header
    class={cn(
        'flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between',
        className,
    )}
>
    <div class="space-y-2.5">
        {#if eyebrow}
            <p
                class="text-xs font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
            >
                {eyebrow}
            </p>
        {/if}
        <h1
            class="text-3xl font-semibold tracking-tight text-foreground sm:text-4xl lg:text-5xl lg:leading-[1.08]"
        >
            {title}
        </h1>
        {#if subtitle}
            <p class="max-w-2xl text-base leading-relaxed text-muted-foreground">
                {subtitle}
            </p>
        {/if}
    </div>

    {#if actions}
        <div class="flex flex-wrap items-center gap-3">
            {@render actions()}
        </div>
    {/if}
</header>
