<script lang="ts">
    import type { Snippet } from 'svelte';
    import SeoHead from '@/components/seo/SeoHead.svelte';

    let {
        title = '',
        description,
        keywords,
        robots,
        children,
    }: {
        title?: string;
        description?: string;
        keywords?: string;
        robots?: string;
        children?: Snippet;
    } = $props();
</script>

<SeoHead {title} {description} {keywords} {robots}>
    {@render children?.()}
</SeoHead>
