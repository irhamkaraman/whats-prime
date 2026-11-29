<script lang="ts">
    import Check from '@lucide/svelte/icons/check';
    import Copy from '@lucide/svelte/icons/copy';
    import { onDestroy } from 'svelte';
    import { useClipboard } from '@/composables/useClipboard.svelte';
    import { cn } from '@/lib/utils';

    export type CodeTab = {
        id: string;
        label: string;
        code: string;
        language?: string;
    };

    let {
        tabs,
        code = '',
        title,
        copyLabel = 'Copy',
        class: className = '',
    }: {
        tabs?: CodeTab[];
        code?: string;
        title?: string;
        copyLabel?: string;
        class?: string;
    } = $props();

    const clipboard = useClipboard();
    let selectedTabId = $state<string | null>(null);

    const activeTab = $derived.by(() => {
        if (!tabs || tabs.length === 0) {
            return null;
        }

        return tabs.find((item) => item.id === selectedTabId) ?? tabs[0];
    });

    const displayCode = $derived(activeTab ? activeTab.code : code);

    onDestroy(() => {
        clipboard.destroy();
    });
</script>

<div
    class={cn(
        'overflow-hidden rounded-3xl border-0 bg-[#1E1B18] text-[#F4F1EA] shadow-none',
        className,
    )}
>
    <div
        class="flex flex-wrap items-center justify-between gap-3 bg-[#272320] px-4 py-3.5 sm:px-5"
    >
        <div class="flex min-w-0 max-w-full flex-wrap items-center gap-2">
            {#if title}
                <span class="mr-2 text-xs font-semibold tracking-wider text-[#A8A29E] uppercase">
                    {title}
                </span>
            {/if}

            {#if tabs && tabs.length > 0}
                <div class="flex max-w-full flex-wrap items-center gap-1 rounded-2xl bg-[#161412] p-1 sm:rounded-full">
                    {#each tabs as tab (tab.id)}
                        {@const isActive = activeTab?.id === tab.id}
                        <button
                            type="button"
                            onclick={() => {
                                selectedTabId = tab.id;
                            }}
                            class={cn(
                                'cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFA2B6]',
                                isActive
                                    ? 'bg-[#E43D12] text-[#FAF9F5]'
                                    : 'text-[#A8A29E] hover:text-[#F4F1EA]',
                            )}
                        >
                            {tab.label}
                        </button>
                    {/each}
                </div>
            {/if}
        </div>

        <button
            type="button"
            onclick={() => clipboard.copy(displayCode)}
            class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-full border-0 bg-[#312C28] px-3 py-1.5 text-xs font-medium text-[#F4F1EA] transition-colors hover:bg-[#3D3732] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FFA2B6]"
        >
            {#if clipboard.copied}
                <Check class="size-3.5 text-[#EFB11D]" />
                <span>Copied</span>
            {:else}
                <Copy class="size-3.5" />
                <span>{copyLabel}</span>
            {/if}
        </button>
    </div>

    <pre
        class="overflow-x-auto p-5 font-mono text-xs leading-relaxed text-[#F4F1EA] sm:p-6 sm:text-sm"
    ><code>{displayCode}</code></pre>
</div>
