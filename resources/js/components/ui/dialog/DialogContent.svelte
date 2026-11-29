<script lang="ts">
    import type { Snippet } from 'svelte';
    import { getContext } from 'svelte';
    import { cn } from '@/lib/utils';
    import { DIALOG_CONTEXT, type DialogContext } from './context';

    let {
        class: className = '',
        children,
    }: { class?: string; children?: Snippet } = $props();

    const { open, setOpen } = getContext<DialogContext>(DIALOG_CONTEXT);

    const close = () => setOpen(false);
</script>

<svelte:window
    onkeydown={(e) => {
        if (e.key === 'Escape' && open()) {
            close();
        }
    }}
/>

{#if open()}
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <button
            type="button"
            class="fixed inset-0 border-0 bg-[#161412]/60 backdrop-blur-xs"
            aria-label="Close"
            onclick={close}
        ></button>
        <div
            class={cn(
                'relative z-10 w-full max-w-lg rounded-3xl border-0 bg-popover p-7 text-popover-foreground shadow-none',
                className,
            )}
            role="dialog"
            aria-modal="true"
        >
            {@render children?.()}
        </div>
    </div>
{/if}
