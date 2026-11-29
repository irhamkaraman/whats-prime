<script lang="ts">
    import { cn } from '@/lib/utils';
    import { getInputOTPContext } from './context';

    let {
        index,
        class: className = '',
    }: {
        index: number;
        class?: string;
    } = $props();

    const ctx = getInputOTPContext();

    const char = $derived(ctx.value()[index]);
    const isActive = $derived(ctx.isFocused() && ctx.activeIndex() === index);
    const hasFakeCaret = $derived(isActive && !char);
</script>

<div
    data-slot="input-otp-slot"
    data-active={isActive}
    class={cn(
        'data-[active=true]:bg-[var(--surface-raised)] data-[active=true]:ring-ring data-[active=true]:aria-invalid:ring-destructive/40 bg-[var(--surface-subtle)] relative flex h-11 w-10 items-center justify-center rounded-xl border-0 text-base font-medium shadow-none transition-all outline-none data-[active=true]:z-10 data-[active=true]:ring-2',
        className,
    )}
>
    {char ?? ''}
    {#if hasFakeCaret}
        <div
            class="pointer-events-none absolute inset-0 flex items-center justify-center"
        >
            <div
                class="animate-caret-blink bg-foreground h-4 w-0.5 duration-1000"
            ></div>
        </div>
    {/if}
</div>
