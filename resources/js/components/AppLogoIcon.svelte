<script lang="ts">
    import WhatsPrimeLogo from '@/components/design/WhatsPrimeLogo.svelte';

    let {
        class: className = '',
    }: {
        class?: string;
        [key: string]: unknown;
    } = $props();
</script>

<WhatsPrimeLogo showWordmark={false} size="sm" class={className} />
