<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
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

    const name = $derived(page.props.name || 'WhatsPrime');
</script>

<div
    class="relative grid min-h-dvh flex-col items-center justify-center bg-background px-6 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0"
>
    <div
        class="relative hidden h-full flex-col justify-between overflow-hidden bg-[#1E1B18] p-12 text-[#F4F1EA] lg:flex"
    >
        <div class="bg-prime-glow pointer-events-none absolute inset-0"></div>

        <Link
            href={home()}
            class="relative z-10 inline-flex w-fit items-center gap-2.5"
        >
            <WhatsPrimeLogo size="md" showWordmark={false} />
            <span class="text-xl font-semibold tracking-tight text-[#F4F1EA]">
                {name}
            </span>
        </Link>

        <div class="relative z-10 max-w-md space-y-4">
            <p
                class="text-xs font-semibold tracking-[0.14em] text-[#FFA2B6] uppercase"
            >
                Editorial Messaging Gateway
            </p>
            <h2 class="text-3xl font-semibold tracking-tight text-[#FAF9F5]">
                Clean, quota-governed WhatsApp API delivery built for modern teams.
            </h2>
            <p class="text-sm leading-relaxed text-[#A8A29E]">
                Manage scoped API keys, inspect real-time message ledgers, and
                scale outbound messaging without device complexity.
            </p>
        </div>
    </div>

    <div class="flex flex-col p-6 lg:p-12">
        <div class="flex items-center justify-between lg:justify-end">
            <Link href={home()} class="lg:hidden">
                <WhatsPrimeLogo size="sm" showWordmark={true} />
            </Link>
            <ThemeToggle compact />
        </div>

        <div
            class="mx-auto my-auto flex w-full max-w-sm flex-col justify-center space-y-6 py-10"
        >
            <div class="flex flex-col space-y-2 text-center">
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
            {@render children?.()}
        </div>
    </div>
</div>
