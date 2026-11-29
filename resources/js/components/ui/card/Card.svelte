<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        class: className = '',
        children,
    }: {
        class?: string;
        children?: Snippet;
    } = $props();
</script>

<div
    data-slot="card"
    class={cn(
        'bg-card text-card-foreground flex flex-col gap-6 rounded-3xl border-0 py-6 shadow-none',
        className,
    )}
>
    {@render children?.()}
</div>
