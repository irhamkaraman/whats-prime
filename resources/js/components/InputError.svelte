<script lang="ts">
    import { cn } from '@/lib/utils';

    let {
        message = '',
        class: className = '',
    }: {
        message?: string;
        class?: string;
    } = $props();
</script>

{#if message}
    <div class={cn(className)}>
        <p class="text-sm font-medium text-[#C82814] dark:text-[#FFA2B6]">
            {message}
        </p>
    </div>
{/if}
