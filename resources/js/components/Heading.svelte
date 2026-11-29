<script lang="ts">
    let {
        title,
        description = '',
        variant = 'default',
    }: {
        title: string;
        description?: string;
        variant?: 'default' | 'small';
    } = $props();
</script>

<header class={variant === 'small' ? 'space-y-1.5' : 'mb-8 space-y-2'}>
    <h2
        class={variant === 'small'
            ? 'text-lg font-semibold tracking-tight text-foreground sm:text-xl'
            : 'text-2xl font-bold tracking-tight text-foreground sm:text-3xl'}
    >
        {title}
    </h2>
    {#if description}
        <p class="text-sm leading-relaxed text-muted-foreground">
            {description}
        </p>
    {/if}
</header>
