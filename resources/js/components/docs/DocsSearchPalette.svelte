<script lang="ts">
    import ArrowUpRight from '@lucide/svelte/icons/arrow-up-right';
    import Search from '@lucide/svelte/icons/search';
    import X from '@lucide/svelte/icons/x';
    import { tick } from 'svelte';
    import { docCategories } from '@/lib/docs/sections';
    import { searchDocs } from '@/lib/docs/search';
    import { cn } from '@/lib/utils';
    import type {
        DocCategoryId,
        DocSearchEntry,
        DocSearchResult,
    } from '@/types/docs';

    let {
        open,
        entries,
        onClose,
        onSelectResult,
    }: {
        open: boolean;
        entries: DocSearchEntry[];
        onClose: () => void;
        onSelectResult: (result: DocSearchResult) => void;
    } = $props();

    let query = $state('');
    let selectedCategory = $state<DocCategoryId>('all');
    let highlightedIndex = $state(0);
    let inputEl = $state<HTMLInputElement | null>(null);

    const results = $derived(searchDocs(entries, query, selectedCategory));

    $effect(() => {
        if (open) {
            highlightedIndex = 0;
            void tick().then(() => {
                inputEl?.focus();
                inputEl?.select();
            });
        }
    });

    $effect(() => {
        if (highlightedIndex >= results.length) {
            highlightedIndex = Math.max(0, results.length - 1);
        }
    });

    function handleKeydown(event: KeyboardEvent): void {
        if (!open) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            onClose();
            return;
        }

        if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (results.length > 0) {
                highlightedIndex = (highlightedIndex + 1) % results.length;
            }
            return;
        }

        if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (results.length > 0) {
                highlightedIndex =
                    (highlightedIndex - 1 + results.length) % results.length;
            }
            return;
        }

        if (event.key === 'Enter' && results[highlightedIndex]) {
            event.preventDefault();
            chooseResult(results[highlightedIndex]);
        }
    }

    function chooseResult(result: DocSearchResult): void {
        onSelectResult(result);
        onClose();
    }

    const quickQueries = [
        'messages/text',
        'media_url',
        '402',
        'X-WhatsPrime-Signature',
        'lockForUpdate',
        'rate limit',
    ];
</script>

<svelte:window onkeydown={handleKeydown} />

{#if open}
    <div
        class="fixed inset-0 z-50 flex items-start justify-center px-4 pt-12 sm:pt-20"
        role="dialog"
        aria-modal="true"
        aria-label="Search Documentation"
    >
        <button
            type="button"
            onclick={onClose}
            aria-label="Close documentation search"
            class="fixed inset-0 cursor-pointer border-0 bg-black/55 backdrop-blur-xs"
        ></button>

        <div
            class="relative z-10 flex max-h-[80vh] w-full max-w-2xl flex-col overflow-hidden rounded-3xl bg-[var(--surface-raised)] text-foreground"
        >
            <!-- Search Input Header -->
            <div class="flex items-center gap-3 bg-[var(--surface-subtle)] px-5 py-4">
                <Search class="size-5 shrink-0 text-[#E43D12]" />
                <input
                    bind:this={inputEl}
                    bind:value={query}
                    type="text"
                    role="searchbox"
                    aria-label="Search documentation"
                    placeholder="Search endpoints, parameters (media_url, to), HTTP errors (402), architecture..."
                    class="w-full border-0 bg-transparent text-sm text-foreground placeholder:text-muted-foreground focus:outline-none sm:text-base"
                />
                {#if query.length > 0}
                    <button
                        type="button"
                        onclick={() => {
                            query = '';
                            inputEl?.focus();
                        }}
                        class="inline-flex shrink-0 cursor-pointer items-center rounded-full border-0 bg-[var(--surface-elevated)] px-2.5 py-1 text-xs font-medium text-muted-foreground hover:text-foreground"
                    >
                        Clear
                    </button>
                {/if}
                <button
                    type="button"
                    onclick={onClose}
                    aria-label="Close search dialog"
                    class="inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full border-0 bg-[var(--surface-elevated)] text-muted-foreground hover:text-foreground"
                >
                    <X class="size-4" />
                </button>
            </div>

            <!-- Category Scope Filter -->
            <div class="flex flex-wrap items-center gap-1.5 px-5 py-3">
                {#each docCategories as category (category.id)}
                    {@const active = selectedCategory === category.id}
                    <button
                        type="button"
                        onclick={() => {
                            selectedCategory = category.id;
                            highlightedIndex = 0;
                        }}
                        class={cn(
                            'cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium transition-colors',
                            active
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-[var(--surface-subtle)] text-muted-foreground hover:bg-[var(--surface-elevated)] hover:text-foreground',
                        )}
                    >
                        {category.shortLabel}
                    </button>
                {/each}
            </div>

            <!-- Results List -->
            <div class="flex-1 space-y-2 overflow-y-auto px-4 pb-4">
                {#if results.length === 0}
                    <div
                        class="space-y-4 rounded-2xl bg-[var(--surface-subtle)] p-6 text-center"
                    >
                        <p class="text-sm font-medium text-foreground">
                            No documentation matches "{query}".
                        </p>
                        <p class="text-xs text-muted-foreground">
                            Try searching an endpoint path, validation rule, status code, or architecture layer:
                        </p>
                        <div class="flex flex-wrap justify-center gap-2">
                            {#each quickQueries as suggestion (suggestion)}
                                <button
                                    type="button"
                                    onclick={() => {
                                        query = suggestion;
                                        selectedCategory = 'all';
                                    }}
                                    class="cursor-pointer rounded-full border-0 bg-[var(--surface-raised)] px-3 py-1.5 font-mono text-xs text-foreground transition-colors hover:bg-[var(--surface-elevated)]"
                                >
                                    {suggestion}
                                </button>
                            {/each}
                        </div>
                    </div>
                {:else}
                    {#each results as result, index (result.id)}
                        {@const isHighlighted = index === highlightedIndex}
                        <button
                            type="button"
                            onmouseenter={() => {
                                highlightedIndex = index;
                            }}
                            onclick={() => chooseResult(result)}
                            class={cn(
                                'flex w-full cursor-pointer items-start justify-between gap-4 rounded-2xl border-0 p-4 text-left transition-colors',
                                isHighlighted
                                    ? 'bg-[var(--surface-elevated)]'
                                    : 'bg-[var(--surface-subtle)] hover:bg-[var(--surface-elevated)]',
                            )}
                        >
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span
                                        class="text-[11px] font-semibold tracking-wider text-[#D6536D] uppercase"
                                    >
                                        {result.kind}
                                    </span>
                                    {#if result.method}
                                        <span
                                            class={cn(
                                                'font-mono text-xs font-semibold uppercase',
                                                result.method === 'GET'
                                                    ? 'text-emerald-700 dark:text-emerald-300'
                                                    : 'text-[#E43D12]',
                                            )}
                                        >
                                            {result.method}
                                        </span>
                                    {/if}
                                    <span class="font-semibold text-foreground">
                                        {result.title}
                                    </span>
                                </div>
                                <p class="line-clamp-2 text-xs leading-relaxed text-muted-foreground">
                                    {result.subtitle}
                                </p>
                            </div>

                            <ArrowUpRight
                                class="mt-0.5 size-4 shrink-0 text-muted-foreground"
                            />
                        </button>
                    {/each}
                {/if}
            </div>

            <div
                class="flex flex-wrap items-center justify-between gap-3 bg-[var(--surface-subtle)] px-5 py-2.5 text-[11px] text-muted-foreground"
            >
                <span>Click any match to jump directly and spotlight the target block.</span>
                <span class="font-mono">Up/Down · Enter · Esc</span>
            </div>
        </div>
    </div>
{/if}
