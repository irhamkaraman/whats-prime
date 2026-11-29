<script lang="ts">
    import Monitor from '@lucide/svelte/icons/monitor';
    import Moon from '@lucide/svelte/icons/moon';
    import Sun from '@lucide/svelte/icons/sun';
    import type { Component, SvelteComponent } from 'svelte';
    import { useTheme, type Appearance } from '@/composables/useTheme.svelte';
    import { cn } from '@/lib/utils';

    const theme = useTheme();

    type IconComponent =
        | Component<{ class?: string }>
        | (new (...args: any[]) => SvelteComponent<{ class?: string }>);

    const tabs: { value: Appearance; Icon: IconComponent; label: string }[] = [
        { value: 'light', Icon: Sun, label: 'Light' },
        { value: 'dark', Icon: Moon, label: 'Dark' },
        { value: 'system', Icon: Monitor, label: 'System' },
    ];

    function handleAppearanceChange(value: Appearance): void {
        theme.updateAppearance(value);
    }
</script>

<div
    role="group"
    aria-label="Theme preference"
    class="inline-flex flex-wrap gap-1.5 rounded-2xl bg-[var(--surface-subtle)] p-1.5"
>
    {#each tabs as { value, Icon, label } (value)}
        {@const active = theme.appearance === value}
        <button
            type="button"
            aria-pressed={active}
            onclick={() => handleAppearanceChange(value)}
            class={cn(
                'inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-xl border-0 px-4 py-2 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
                active
                    ? 'bg-[var(--surface-raised)] font-semibold text-foreground'
                    : 'text-muted-foreground hover:bg-[var(--surface-elevated)]/60 hover:text-foreground',
            )}
        >
            <Icon
                class={cn(
                    'size-4',
                    active && value === 'light'
                        ? 'text-[#E43D12]'
                        : active && value === 'dark'
                          ? 'text-[#EFB11D]'
                          : '',
                )}
            />
            <span>{label}</span>
        </button>
    {/each}
</div>
