<script lang="ts">
    import Monitor from '@lucide/svelte/icons/monitor';
    import Moon from '@lucide/svelte/icons/moon';
    import Sun from '@lucide/svelte/icons/sun';
    import { useTheme, type Appearance } from '@/composables/useTheme.svelte';
    import { cn } from '@/lib/utils';

    let {
        compact = false,
        class: className = '',
    }: {
        compact?: boolean;
        class?: string;
    } = $props();

    const theme = useTheme();

    const options: Array<{
        value: Appearance;
        label: string;
        icon: typeof Sun;
    }> = [
        { value: 'light', label: 'Light', icon: Sun },
        { value: 'dark', label: 'Dark', icon: Moon },
        { value: 'system', label: 'System', icon: Monitor },
    ];
</script>

{#if compact}
    <button
        type="button"
        onclick={() => theme.toggleTheme()}
        aria-label={theme.resolvedAppearance === 'dark'
            ? 'Switch to light theme'
            : 'Switch to dark theme'}
        title={theme.resolvedAppearance === 'dark'
            ? 'Switch to light theme'
            : 'Switch to dark theme'}
        class={cn(
            'inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-0 bg-[var(--surface-subtle)] text-foreground shadow-none transition-colors hover:bg-[var(--surface-elevated)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
            className,
        )}
    >
        {#if theme.resolvedAppearance === 'dark'}
            <Sun class="size-4 text-[#EFB11D]" />
        {:else}
            <Moon class="size-4 text-[#E43D12]" />
        {/if}
    </button>
{:else}
    <div
        role="group"
        aria-label="Theme preference"
        class={cn(
            'inline-flex items-center gap-1 rounded-full bg-[var(--surface-subtle)] p-1',
            className,
        )}
    >
        {#each options as option (option.value)}
            {@const active = theme.appearance === option.value}
            <button
                type="button"
                onclick={() => theme.updateAppearance(option.value)}
                aria-pressed={active}
                class={cn(
                    'inline-flex cursor-pointer items-center gap-1.5 rounded-full border-0 px-3 py-1.5 text-xs font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring',
                    active
                        ? 'bg-[var(--surface-raised)] text-foreground'
                        : 'text-muted-foreground hover:text-foreground',
                )}
            >
                <option.icon class="size-3.5" />
                <span>{option.label}</span>
            </button>
        {/each}
    </div>
{/if}
