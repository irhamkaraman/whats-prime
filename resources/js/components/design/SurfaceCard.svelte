<script lang="ts">
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    type CardTone = 'raised' | 'subtle' | 'elevated' | 'gradient';
    type CardPadding = 'none' | 'sm' | 'md' | 'lg';

    let {
        tone = 'raised',
        padding = 'md',
        class: className = '',
        children,
    }: {
        tone?: CardTone;
        padding?: CardPadding;
        class?: string;
        children: Snippet;
    } = $props();

    const toneClasses: Record<CardTone, string> = {
        raised: 'bg-[var(--surface-raised)] text-card-foreground',
        subtle: 'bg-[var(--surface-subtle)] text-foreground',
        elevated: 'bg-[var(--surface-elevated)] text-foreground',
        gradient:
            'bg-linear-to-br from-[#E43D12]/10 via-[#D6536D]/8 to-[#EFB11D]/12 text-foreground dark:from-[#E43D12]/16 dark:via-[#D6536D]/12 dark:to-[#EFB11D]/14',
    };

    const paddingClasses: Record<CardPadding, string> = {
        none: 'p-0',
        sm: 'rounded-2xl p-4 sm:p-5',
        md: 'rounded-3xl p-6 sm:p-7',
        lg: 'rounded-3xl p-7 sm:p-10',
    };
</script>

<div
    class={cn(
        'border-0 shadow-none transition-colors',
        padding === 'none' ? 'rounded-3xl' : '',
        toneClasses[tone],
        paddingClasses[padding],
        className,
    )}
>
    {@render children()}
</div>
