<script lang="ts">
    import {
        Select,
        SelectContent,
        SelectItem,
        SelectTrigger,
    } from '@/components/ui/select';
    import { cn } from '@/lib/utils';

    export type SelectOption = {
        value: string;
        label: string;
        disabled?: boolean;
    };

    let {
        value = $bindable(''),
        options,
        name,
        id,
        placeholder = 'Select an option',
        disabled = false,
        onchange,
        class: className = '',
    }: {
        value?: string;
        options: SelectOption[];
        name?: string;
        id?: string;
        placeholder?: string;
        disabled?: boolean;
        onchange?: (value: string) => void;
        class?: string;
    } = $props();

    const selectedLabel = $derived(
        options.find((item) => item.value === value)?.label ?? placeholder,
    );

    const isPlaceholder = $derived(
        !options.some((item) => item.value === value),
    );

    function handleValueChange(nextValue: string): void {
        value = nextValue;
        onchange?.(nextValue);
    }
</script>

<div class={cn('relative w-full', className)}>
    {#if name}
        <input type="hidden" {name} {value} {disabled} />
    {/if}

    <Select {value} {disabled} onValueChange={handleValueChange}>
        <SelectTrigger
            {id}
            class="h-10 w-full justify-between rounded-xl bg-[var(--surface-subtle)] px-3.5 text-sm text-foreground hover:bg-[var(--surface-elevated)]"
        >
            <span
                data-slot="select-value"
                class={cn(
                    'truncate',
                    isPlaceholder ? 'text-muted-foreground' : 'text-foreground',
                )}
            >
                {selectedLabel}
            </span>
        </SelectTrigger>

        <SelectContent class="w-[var(--bits-select-anchor-width)]">
            {#each options as option (option.value)}
                <SelectItem
                    value={option.value}
                    label={option.label}
                    disabled={option.disabled}
                    class="rounded-xl px-3 py-2 text-sm"
                />
            {/each}
        </SelectContent>
    </Select>
</div>
