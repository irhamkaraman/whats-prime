<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import ThemeToggle from '@/components/design/ThemeToggle.svelte';
    import WhatsPrimeLogo from '@/components/design/WhatsPrimeLogo.svelte';
    import { home } from '@/routes';

    let {
        title = '',
        description = '',
        children,
    }: {
        title?: string;
        description?: string;
        children?: Snippet;
    } = $props();
</script>

<div
    class="bg-background bg-prime-glow flex min-h-svh flex-col items-center justify-center gap-8 p-6 md:p-10"
>
    <div class="flex w-full max-w-md items-center justify-between gap-4">
        <Link
            href={home()}
            class="inline-flex items-center rounded-2xl p-1 transition-opacity hover:opacity-85"
        >
            <WhatsPrimeLogo size="md" showWordmark={true} />
        </Link>

        <ThemeToggle compact />
    </div>

    <div class="w-full max-w-md">
        <SurfaceCard tone="raised" padding="lg" class="space-y-7">
            {#if title || description}
                <div class="space-y-2 text-center">
                    {#if title}
                        <h1
                            class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl"
                        >
                            {title}
                        </h1>
                    {/if}
                    {#if description}
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {description}
                        </p>
                    {/if}
                </div>
            {/if}

            {@render children?.()}
        </SurfaceCard>
    </div>
</div>
