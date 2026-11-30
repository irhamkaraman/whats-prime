<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import Menu from '@lucide/svelte/icons/menu';
    import Search from '@lucide/svelte/icons/search';
    import ThemeToggle from '@/components/design/ThemeToggle.svelte';
    import WhatsPrimeLogo from '@/components/design/WhatsPrimeLogo.svelte';
    import { toUrl } from '@/lib/utils';
    import { dashboard, home, login } from '@/routes';

    let {
        onOpenSearch,
        onToggleMobileNav,
    }: {
        onOpenSearch: () => void;
        onToggleMobileNav: () => void;
    } = $props();

    const auth = $derived(page.props.auth);
</script>

<header
    class="sticky top-0 z-30 bg-[var(--surface-canvas)]/88 backdrop-blur-xl"
>
    <div
        class="mx-auto flex w-full max-w-[90rem] items-center justify-between gap-3 px-4 py-3.5 sm:px-8 lg:px-10"
    >
        <div class="flex min-w-0 items-center gap-3">
            <button
                type="button"
                onclick={onToggleMobileNav}
                aria-label="Open documentation navigation"
                class="inline-flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full border-0 bg-[var(--surface-raised)] text-foreground transition-colors hover:bg-[var(--surface-elevated)] lg:hidden"
            >
                <Menu class="size-4" />
            </button>

            <Link
                href={toUrl(home())}
                class="inline-flex shrink-0 items-center rounded-2xl p-1 transition-opacity hover:opacity-85"
            >
                <WhatsPrimeLogo size="sm" showWordmark={true} />
            </Link>

            <span
                class="hidden text-xs font-semibold tracking-[0.14em] text-muted-foreground uppercase sm:inline-block"
            >
                / Documentation
            </span>
        </div>

        <button
            type="button"
            onclick={onOpenSearch}
            aria-label="Search documentation"
            class="group flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-full border-0 bg-[var(--surface-raised)] text-muted-foreground transition-colors hover:bg-[var(--surface-elevated)] hover:text-foreground sm:h-10 sm:w-auto sm:flex-1 sm:max-w-md sm:justify-between sm:gap-3 sm:px-4 sm:text-left sm:text-sm"
        >
            <span class="flex min-w-0 items-center gap-2.5">
                <Search class="size-4 shrink-0 text-[#E43D12]" />
                <span class="hidden truncate sm:inline">
                    Search endpoints, params, error codes...
                </span>
            </span>
            <kbd
                class="hidden shrink-0 rounded-lg bg-[var(--surface-subtle)] px-2 py-0.5 font-mono text-[11px] font-medium text-muted-foreground sm:inline-block"
            >
                Ctrl K
            </kbd>
        </button>

        <nav
            aria-label="Documentation Header"
            class="flex shrink-0 items-center gap-2 sm:gap-3"
        >
            <ThemeToggle compact />

            {#if auth.user}
                <Link
                    href={toUrl(dashboard())}
                    class="inline-flex h-10 items-center gap-2 rounded-full bg-primary px-4 text-xs font-semibold whitespace-nowrap text-primary-foreground transition-colors hover:bg-primary/90 sm:px-5 sm:text-sm"
                >
                    <span>Dashboard</span>
                    <ArrowRight class="size-4" />
                </Link>
            {:else}
                <Link
                    href={toUrl(login())}
                    class="inline-flex h-10 items-center rounded-full bg-[var(--surface-raised)] px-4 text-xs font-semibold whitespace-nowrap text-foreground transition-colors hover:bg-[var(--surface-elevated)] sm:px-5 sm:text-sm"
                >
                    Log in
                </Link>
            {/if}
        </nav>
    </div>
</header>
