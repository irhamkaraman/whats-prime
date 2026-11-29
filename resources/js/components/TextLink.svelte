<script lang="ts">
    import type { LinkComponentBaseProps, Method } from '@inertiajs/core';
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { cn } from '@/lib/utils';

    let {
        href,
        tabindex,
        method,
        as,
        class: className = '',
        children,
        ...rest
    }: {
        href: LinkComponentBaseProps['href'];
        tabindex?: number;
        method?: Method;
        as?: keyof HTMLElementTagNameMap;
        class?: string;
        children?: Snippet;
        [key: string]: unknown;
    } = $props();
</script>

<Link
    {href}
    {tabindex}
    {method}
    {as}
    class={cn(
        'font-medium text-foreground underline decoration-[#E43D12]/45 underline-offset-4 transition-colors duration-200 hover:text-[#E43D12] hover:decoration-[#E43D12] dark:decoration-[#FFA2B6]/45 dark:hover:text-[#FFA2B6] dark:hover:decoration-[#FFA2B6]',
        className,
    )}
    {...rest}
>
    {@render children?.()}
</Link>
