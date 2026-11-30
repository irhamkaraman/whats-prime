<script lang="ts">
    import Search from '@lucide/svelte/icons/search';
    import X from '@lucide/svelte/icons/x';
    import { docCategories, docNavItems } from '@/lib/docs/sections';
    import { cn } from '@/lib/utils';
    import type { DocCategoryId } from '@/types/docs';

    let {
        activeCategory,
        activeSectionId,
        mobileOpen,
        onSelectCategory,
        onNavigate,
        onOpenSearch,
        onCloseMobile,
    }: {
        activeCategory: DocCategoryId;
        activeSectionId: string;
        mobileOpen: boolean;
        onSelectCategory: (category: DocCategoryId) => void;
        onNavigate: (anchorId: string) => void;
        onOpenSearch: () => void;
        onCloseMobile: () => void;
    } = $props();

    const groupedNav = $derived.by(() => {
        const categories = docCategories.filter((cat) => {
            if (cat.id === 'all') {
                return false;
            }
            if (activeCategory !== 'all') {
                return cat.id === activeCategory;
            }
            return true;
        });

        return categories.map((category) => ({
            category,
            items: docNavItems.filter((item) => item.category === category.id),
        }));
    });

    function handleJump(anchorId: string): void {
        onNavigate(anchorId);
        onCloseMobile();
    }
</script>

{#snippet sidebarContent()}
    <div class="space-y-6">
        <div class="space-y-2">
            <p
                class="text-[11px] font-semibold tracking-[0.14em] text-[#E43D12] uppercase"
            >
                Filter Scope
            </p>
            <div class="flex flex-wrap gap-1.5">
                {#each docCategories as category (category.id)}
                    {@const isSelected = activeCategory === category.id}
                    <button
                        type="button"
                        onclick={() => onSelectCategory(category.id)}
                        class={cn(
                            'cursor-pointer rounded-full border-0 px-3 py-1.5 text-xs font-medium transition-colors',
                            isSelected
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-[var(--surface-raised)] text-muted-foreground hover:bg-[var(--surface-elevated)] hover:text-foreground',
                        )}
                    >
                        {category.shortLabel}
                    </button>
                {/each}
            </div>
        </div>

        <nav aria-label="Documentation Sections" class="space-y-6">
            {#each groupedNav as group (group.category.id)}
                <div class="space-y-2">
                    <p
                        class="px-3 text-[11px] font-semibold tracking-[0.14em] text-muted-foreground uppercase"
                    >
                        {group.category.label}
                    </p>
                    <ul class="space-y-1">
                        {#each group.items as item (item.id)}
                            {@const isActive = activeSectionId === item.id}
                            <li>
                                <button
                                    type="button"
                                    onclick={() => handleJump(item.id)}
                                    class={cn(
                                        'flex w-full cursor-pointer items-center justify-between gap-2 rounded-2xl border-0 px-3 py-2 text-left text-sm transition-colors',
                                        isActive
                                            ? 'bg-[var(--surface-raised)] font-semibold text-foreground'
                                            : 'bg-transparent text-muted-foreground hover:bg-[var(--surface-subtle)] hover:text-foreground',
                                    )}
                                >
                                    <span class="truncate">{item.title}</span>
                                    {#if item.method}
                                        <span
                                            class={cn(
                                                'shrink-0 font-mono text-[10px] font-semibold uppercase',
                                                item.method === 'GET'
                                                    ? 'text-emerald-700 dark:text-emerald-300'
                                                    : 'text-[#E43D12]',
                                            )}
                                        >
                                            {item.method}
                                        </span>
                                    {/if}
                                </button>
                            </li>
                        {/each}
                    </ul>
                </div>
            {/each}
        </nav>
    </div>
{/snippet}

<!-- Desktop Sticky Sidebar -->
<aside
    class="hidden w-64 shrink-0 lg:block xl:w-72"
    aria-label="Desktop Documentation Navigation"
>
    <div
        class="sticky top-24 max-h-[calc(100vh-7rem)] overflow-y-auto pr-2 pb-10"
    >
        {@render sidebarContent()}
    </div>
</aside>

<!-- Mobile Drawer -->
{#if mobileOpen}
    <div
        class="fixed inset-0 z-50 flex lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Documentation Navigation"
    >
        <button
            type="button"
            onclick={onCloseMobile}
            aria-label="Close navigation backdrop"
            class="fixed inset-0 cursor-pointer border-0 bg-black/45 backdrop-blur-xs"
        ></button>

        <div
            class="relative z-10 flex h-full w-80 max-w-[85vw] flex-col gap-5 overflow-y-auto bg-[var(--surface-canvas)] p-6"
        >
            <div class="flex items-center justify-between gap-3">
                <p class="text-sm font-semibold text-foreground">
                    Documentation Menu
                </p>
                <button
                    type="button"
                    onclick={onCloseMobile}
                    aria-label="Close navigation"
                    class="inline-flex size-9 cursor-pointer items-center justify-center rounded-full border-0 bg-[var(--surface-raised)] text-foreground"
                >
                    <X class="size-4" />
                </button>
            </div>

            <button
                type="button"
                onclick={() => {
                    onCloseMobile();
                    onOpenSearch();
                }}
                class="flex h-11 w-full cursor-pointer items-center gap-2.5 rounded-full border-0 bg-[var(--surface-raised)] px-4 text-left text-sm text-muted-foreground"
            >
                <Search class="size-4 shrink-0 text-[#E43D12]" />
                <span class="truncate">Search docs...</span>
            </button>

            {@render sidebarContent()}
        </div>
    </div>
{/if}
