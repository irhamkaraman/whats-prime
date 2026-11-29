<script lang="ts">
    import { cn } from '@/lib/utils';
    import Check from '@lucide/svelte/icons/check';

    let {
        checked = $bindable(false),
        disabled = false,
        class: className = '',
        id,
        name,
        value = '1',
        onCheckedChange,
        ...rest
    }: {
        checked?: boolean;
        disabled?: boolean;
        class?: string;
        id?: string;
        name?: string;
        value?: string;
        onCheckedChange?: (checked: boolean) => void;
        [key: string]: unknown;
    } = $props();
</script>

<button
    type="button"
    role="checkbox"
    aria-checked={checked}
    data-state={checked ? 'checked' : 'unchecked'}
    data-slot="checkbox"
    {disabled}
    {id}
    class={cn(
        'peer border-0 bg-[var(--surface-elevated)] data-[state=checked]:bg-primary data-[state=checked]:text-primary-foreground focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring aria-invalid:ring-2 aria-invalid:ring-destructive/40 size-4.5 shrink-0 rounded-md shadow-none transition-colors disabled:cursor-not-allowed disabled:opacity-50',
        className,
    )}
    onclick={() => {
        if (!disabled) {
            checked = !checked;
            onCheckedChange?.(checked);
        }
    }}
    {...rest}
>
    {#if checked}
        <div
            data-slot="checkbox-indicator"
            class="grid place-content-center text-current transition-none"
        >
            <Check class="size-3.5" />
        </div>
    {/if}
</button>
{#if name && checked && !disabled}
    <input type="hidden" {name} {value} />
{/if}
