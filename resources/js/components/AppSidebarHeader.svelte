<script lang="ts">
    import Breadcrumbs from '@/components/Breadcrumbs.svelte';
    import ThemeToggle from '@/components/design/ThemeToggle.svelte';
    import { SidebarTrigger } from '@/components/ui/sidebar';
    import type { BreadcrumbItem } from '@/types';

    let {
        breadcrumbs = [],
    }: {
        breadcrumbs?: BreadcrumbItem[];
    } = $props();
</script>

<header
    class="flex h-16 shrink-0 items-center justify-between gap-4 px-5 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-14 md:px-8"
>
    <div class="flex min-w-0 items-center gap-3">
        <SidebarTrigger class="-ml-1" />
        {#if breadcrumbs && breadcrumbs.length > 0}
            <Breadcrumbs {breadcrumbs} />
        {/if}
    </div>

    <div class="flex shrink-0 items-center gap-2">
        <ThemeToggle compact />
    </div>
</header>
