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
    class="bg-background bg-prime-glow flex min-h-svh flex-col justify-between p-6 sm:p-10"
>
    <header
        class="mx-auto flex w-full max-w-5xl items-center justify-between gap-4"
    >
        <Link
            href={home()}
            class="inline-flex items-center rounded-2xl p-1 transition-opacity hover:opacity-85"
        >
            <WhatsPrimeLogo size="md" showWordmark={true} />
        </Link>

        <ThemeToggle compact />
    </header>

    <main
        class="mx-auto my-auto flex w-full max-w-md flex-col items-center py-10"
    >
        <SurfaceCard tone="raised" padding="lg" class="w-full space-y-8">
            {#if title || description}
                <div class="space-y-2.5 text-center">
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
    </main>

    <footer class="mx-auto w-full max-w-5xl text-center">
        <p class="text-xs text-muted-foreground">
            WhatsPrime Gateway Platform
        </p>
    </footer>
</div>
