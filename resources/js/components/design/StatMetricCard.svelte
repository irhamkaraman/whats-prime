<script lang="ts">
    import type { Component } from 'svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { cn } from '@/lib/utils';

    type MetricAccent = 'vermilion' | 'rose' | 'pink' | 'gold';
    type IconComponent = Component<{ class?: string }>;

    let {
        label,
        value,
        sublabel,
        progress,
        accent = 'vermilion',
        icon: Icon,
        class: className = '',
    }: {
        label: string;
        value: string | number;
        sublabel?: string;
        progress?: number;
        accent?: MetricAccent;
        icon?: IconComponent;
        class?: string;
    } = $props();

    const iconWrapClasses: Record<MetricAccent, string> = {
        vermilion: 'bg-[#E43D12]/12 text-[#E43D12] dark:bg-[#E43D12]/20',
        rose: 'bg-[#D6536D]/12 text-[#D6536D] dark:bg-[#D6536D]/20',
        pink: 'bg-[#FFA2B6]/24 text-[#B83254] dark:bg-[#FFA2B6]/16 dark:text-[#FFA2B6]',
        gold: 'bg-[#EFB11D]/18 text-[#9E7005] dark:bg-[#EFB11D]/20 dark:text-[#EFB11D]',
    };

    const barClasses: Record<MetricAccent, string> = {
        vermilion: 'bg-[#E43D12]',
        rose: 'bg-[#D6536D]',
        pink: 'bg-[#FFA2B6]',
        gold: 'bg-[#EFB11D]',
    };

    const clampedProgress = $derived(
        typeof progress === 'number'
            ? Math.max(0, Math.min(100, Math.round(progress)))
            : null,
    );
</script>

<SurfaceCard tone="raised" padding="md" class={cn('flex flex-col gap-5', className)}>
    <div class="flex items-start justify-between gap-4">
        <span class="text-sm font-medium text-muted-foreground">{label}</span>
        {#if Icon}
            <span
                class={cn(
                    'inline-flex size-10 shrink-0 items-center justify-center rounded-2xl',
                    iconWrapClasses[accent],
                )}
            >
                <Icon class="size-5" />
            </span>
        {/if}
    </div>

    <div class="space-y-1.5">
        <div
            class="text-3xl font-semibold tracking-tight text-foreground tabular-nums sm:text-4xl"
        >
            {value}
        </div>
        {#if sublabel}
            <p class="text-sm text-muted-foreground">{sublabel}</p>
        {/if}
    </div>

    {#if clampedProgress !== null}
        <div class="space-y-1.5">
            <div
                class="h-2 w-full overflow-hidden rounded-full bg-[var(--surface-subtle)]"
                role="progressbar"
                aria-valuenow={clampedProgress}
                aria-valuemin={0}
                aria-valuemax={100}
                aria-label={label}
            >
                <div
                    class={cn(
                        'h-full rounded-full transition-[width] duration-300',
                        barClasses[accent],
                    )}
                    style={`width: ${clampedProgress}%;`}
                ></div>
            </div>
        </div>
    {/if}
</SurfaceCard>
