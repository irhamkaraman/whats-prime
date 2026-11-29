<script lang="ts">
    import { cn } from '@/lib/utils';

    let { class: className = '', orientation = 'horizontal', ...rest } = $props();

    const base = $derived(
        orientation === 'vertical'
            ? 'h-full w-2 bg-transparent'
            : 'h-2 w-full bg-transparent',
    );
</script>

<div class={cn('shrink-0', base, className)} role="separator" {...rest}></div>
