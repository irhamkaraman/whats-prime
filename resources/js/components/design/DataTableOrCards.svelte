<script module lang="ts">
    export type DataColumn = {
        key: string;
        label: string;
        align?: 'left' | 'right' | 'center';
        class?: string;
    };
</script>

<script lang="ts" generics="T">
    import Inbox from '@lucide/svelte/icons/inbox';
    import type { Snippet } from 'svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { cn } from '@/lib/utils';

    let {
        items,
        columns,
        row,
        card,
        keyField,
        emptyTitle = 'No records yet',
        emptyMessage = 'Nothing to display right now.',
        class: className = '',
    }: {
        items: T[];
        columns: DataColumn[];
        row: Snippet<[T, number]>;
        card: Snippet<[T, number]>;
        keyField?: (item: T, index: number) => string | number;
        emptyTitle?: string;
        emptyMessage?: string;
        class?: string;
    } = $props();

    const alignClasses: Record<'left' | 'right' | 'center', string> = {
        left: 'text-left',
        right: 'text-right',
        center: 'text-center',
    };
</script>

{#if items.length === 0}
    <SurfaceCard tone="subtle" padding="lg" class={cn('text-center', className)}>
        <div class="mx-auto flex max-w-md flex-col items-center gap-3">
            <span
                class="inline-flex size-12 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-muted-foreground"
            >
                <Inbox class="size-5" />
            </span>
            <h3 class="text-base font-semibold text-foreground">{emptyTitle}</h3>
            <p class="text-sm text-muted-foreground">{emptyMessage}</p>
        </div>
    </SurfaceCard>
{:else}
    <div class={cn('w-full', className)}>
        <!-- Desktop Table View -->
        <div
            class="hidden overflow-x-auto rounded-3xl bg-[var(--surface-raised)] p-2 lg:block"
        >
            <table
                class="w-full text-sm"
                style="border-collapse: separate; border-spacing: 0 0.375rem;"
            >
                <thead>
                    <tr class="bg-[var(--surface-subtle)] text-xs font-semibold tracking-wider text-muted-foreground uppercase">
                        {#each columns as column (column.key)}
                            <th
                                class={cn(
                                    'px-4 py-3 first:rounded-l-2xl last:rounded-r-2xl',
                                    alignClasses[column.align ?? 'left'],
                                    column.class,
                                )}
                            >
                                {column.label}
                            </th>
                        {/each}
                    </tr>
                </thead>
                <tbody>
                    {#each items as item, index (keyField ? keyField(item, index) : index)}
                        <tr
                            class="rounded-2xl transition-colors odd:bg-[var(--surface-raised)] even:bg-[var(--surface-subtle)]/45 hover:bg-[var(--surface-subtle)]"
                        >
                            {@render row(item, index)}
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>

        <!-- Mobile & Tablet Stacked Cards View -->
        <div class="grid gap-3 lg:hidden">
            {#each items as item, index (keyField ? keyField(item, index) : index)}
                <SurfaceCard tone="raised" padding="sm">
                    {@render card(item, index)}
                </SurfaceCard>
            {/each}
        </div>
    </div>
{/if}
