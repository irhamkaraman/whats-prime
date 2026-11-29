<script lang="ts">
    import { cn } from '@/lib/utils';

    type StatusVariant = 'success' | 'warning' | 'danger' | 'neutral' | 'accent';

    let {
        label,
        variant = 'neutral',
        pulse = false,
        class: className = '',
    }: {
        label: string;
        variant?: StatusVariant;
        pulse?: boolean;
        class?: string;
    } = $props();

    const pillClasses: Record<StatusVariant, string> = {
        success:
            'bg-emerald-500/15 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
        warning:
            'bg-[#EFB11D]/22 text-[#8C6203] dark:bg-[#EFB11D]/20 dark:text-[#EFB11D]',
        danger:
            'bg-[#D6536D]/16 text-[#A32944] dark:bg-[#D6536D]/22 dark:text-[#FFA2B6]',
        neutral:
            'bg-[var(--surface-subtle)] text-muted-foreground',
        accent:
            'bg-[#E43D12]/14 text-[#B92E0B] dark:bg-[#E43D12]/22 dark:text-[#FFA2B6]',
    };

    const dotClasses: Record<StatusVariant, string> = {
        success: 'bg-emerald-600 dark:bg-emerald-400',
        warning: 'bg-[#EFB11D]',
        danger: 'bg-[#D6536D] dark:bg-[#FFA2B6]',
        neutral: 'bg-muted-foreground',
        accent: 'bg-[#E43D12]',
    };
</script>

<span
    class={cn(
        'inline-flex items-center gap-1.5 rounded-full border-0 px-3 py-1 text-xs font-medium whitespace-nowrap',
        pillClasses[variant],
        className,
    )}
>
    <span
        aria-hidden="true"
        class={cn(
            'size-1.5 shrink-0 rounded-full',
            dotClasses[variant],
            pulse ? 'animate-pulse' : '',
        )}
    ></span>
    <span>{label}</span>
</span>
