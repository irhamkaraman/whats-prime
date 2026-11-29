<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    type Variant = 'default' | 'destructive';

    const base =
        'relative w-full rounded-2xl border-0 px-5 py-4 text-sm grid has-[>svg]:grid-cols-[calc(var(--spacing)*4)_1fr] grid-cols-[0_1fr] has-[>svg]:gap-x-3 gap-y-0.5 items-start [&>svg]:size-4 [&>svg]:translate-y-0.5 [&>svg]:text-current';

    const variantClasses: Record<Variant, string> = {
        default: 'bg-[var(--surface-raised)] text-card-foreground',
        destructive:
            'bg-destructive/12 text-destructive [&>svg]:text-current *:data-[slot=alert-description]:text-destructive/90',
    };

    let {
        variant = 'default',
        class: className = '',
        children,
    }: {
        variant?: Variant;
        class?: string;
        children?: Snippet;
    } = $props();
</script>

<div
    data-slot="alert"
    class={cn(base, variantClasses[variant], className)}
    role="alert"
>
    {@render children?.()}
</div>
