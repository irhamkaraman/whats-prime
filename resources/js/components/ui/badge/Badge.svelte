<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    type Variant = 'default' | 'secondary' | 'destructive' | 'outline';

    const base =
        'inline-flex items-center justify-center rounded-full border-0 px-2.5 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 [&>svg]:size-3 gap-1 [&>svg]:pointer-events-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring aria-invalid:ring-2 aria-invalid:ring-destructive/40 transition-colors overflow-hidden';

    const variantClasses: Record<Variant, string> = {
        default:
            'bg-primary text-primary-foreground [a&]:hover:bg-primary/90',
        secondary:
            'bg-secondary text-secondary-foreground [a&]:hover:bg-secondary/85',
        destructive:
            'bg-destructive/15 text-destructive [a&]:hover:bg-destructive/25',
        outline:
            'bg-[var(--surface-subtle)] text-foreground [a&]:hover:bg-accent [a&]:hover:text-accent-foreground',
    };

    let {
        variant = 'default',
        class: className = '',
        children,
        ...rest
    }: {
        variant?: Variant;
        class?: string;
        children?: Snippet;
        [key: string]: unknown;
    } = $props();
</script>

<div
    data-slot="badge"
    class={cn(base, variantClasses[variant], className)}
    {...rest}
>
    {@render children?.()}
</div>
