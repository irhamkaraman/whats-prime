<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import LayoutGrid from '@lucide/svelte/icons/layout-grid';
    import Menu from '@lucide/svelte/icons/menu';
    import MessageSquare from '@lucide/svelte/icons/message-square';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import AppLogo from '@/components/AppLogo.svelte';
    import Breadcrumbs from '@/components/Breadcrumbs.svelte';
    import ThemeToggle from '@/components/design/ThemeToggle.svelte';
    import {
        Avatar,
        AvatarFallback,
        AvatarImage,
    } from '@/components/ui/avatar';
    import { Button } from '@/components/ui/button';
    import {
        DropdownMenu,
        DropdownMenuContent,
        DropdownMenuTrigger,
    } from '@/components/ui/dropdown-menu';
    import {
        NavigationMenu,
        NavigationMenuItem,
        NavigationMenuList,
        navigationMenuTriggerStyle,
    } from '@/components/ui/navigation-menu';
    import {
        Sheet,
        SheetContent,
        SheetHeader,
        SheetTitle,
        SheetTrigger,
    } from '@/components/ui/sheet';
    import UserMenuContent from '@/components/UserMenuContent.svelte';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { getInitials } from '@/lib/initials';
    import { toUrl } from '@/lib/utils';
    import { dashboard } from '@/routes';
    import { index as adminQuotasIndex } from '@/routes/admin/quotas';
    import { index as apiKeysIndex } from '@/routes/api-keys';
    import { index as messagesIndex } from '@/routes/messages';
    import type { BreadcrumbItem, NavItem } from '@/types';

    let {
        breadcrumbs = [],
    }: {
        breadcrumbs?: BreadcrumbItem[];
    } = $props();

    const auth = $derived(page.props.auth);
    const isAdmin = $derived(auth.user?.role === 'admin');
    const url = currentUrlState();

    const activeItemStyles =
        'bg-[#E43D12]/12 text-[#E43D12] dark:bg-[#E43D12]/20 dark:text-[#FFA2B6]';

    const mainNavItems = $derived<NavItem[]>([
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
        {
            title: 'API Keys',
            href: apiKeysIndex(),
            icon: KeyRound,
        },
        {
            title: 'Messages',
            href: messagesIndex(),
            icon: MessageSquare,
        },
        ...(isAdmin
            ? [
                  {
                      title: 'Admin Panel',
                      href: adminQuotasIndex(),
                      icon: ShieldCheck,
                  },
              ]
            : []),
    ]);
</script>

<div class="bg-[var(--surface-raised)]">
    <div class="mx-auto flex h-16 items-center px-4 md:max-w-7xl md:px-6">
        <!-- Mobile Menu -->
        <div class="lg:hidden">
            <Sheet>
                <SheetTrigger asChild>
                    {#snippet children(props)}
                        <Button
                            variant="ghost"
                            size="icon"
                            class="mr-2 h-9 w-9 rounded-xl"
                            onclick={props.onclick}
                            aria-expanded={props['aria-expanded']}
                        >
                            <Menu class="h-5 w-5" />
                        </Button>
                    {/snippet}
                </SheetTrigger>
                <SheetContent side="left" class="w-[300px] p-6">
                    <SheetTitle class="sr-only">Navigation menu</SheetTitle>
                    <SheetHeader class="flex justify-start text-left">
                        <AppLogo />
                    </SheetHeader>
                    <div
                        class="flex h-full flex-1 flex-col justify-between space-y-4 pt-6 pb-10"
                    >
                        <nav class="-mx-2 space-y-1.5">
                            {#each mainNavItems as item (toUrl(item.href))}
                                <Link
                                    href={toUrl(item.href)}
                                    class="flex items-center gap-x-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors hover:bg-[var(--surface-subtle)] {url.whenCurrentUrl(
                                        item.href,
                                        url.currentUrl,
                                        activeItemStyles,
                                        'text-muted-foreground',
                                    ) ?? ''}"
                                >
                                    {#if item.icon}
                                        <item.icon class="h-4 w-4" />
                                    {/if}
                                    {item.title}
                                </Link>
                            {/each}
                        </nav>
                    </div>
                </SheetContent>
            </Sheet>
        </div>

        <Link href={toUrl(dashboard())} class="flex items-center gap-x-2">
            <AppLogo />
        </Link>

        <!-- Desktop Menu -->
        <div class="hidden h-full lg:flex lg:flex-1">
            <NavigationMenu class="ml-10 flex h-full items-stretch">
                <NavigationMenuList class="flex h-full items-center gap-1.5">
                    {#each mainNavItems as item (toUrl(item.href))}
                        <NavigationMenuItem class="relative flex items-center">
                            <Link
                                class="{navigationMenuTriggerStyle()} {url.whenCurrentUrl(
                                    item.href,
                                    url.currentUrl,
                                    activeItemStyles,
                                    'text-muted-foreground hover:bg-[var(--surface-subtle)] hover:text-foreground',
                                ) ?? ''} h-9 cursor-pointer rounded-full px-4"
                                href={toUrl(item.href)}
                            >
                                {#if item.icon}
                                    <item.icon class="mr-2 h-4 w-4" />
                                {/if}
                                {item.title}
                            </Link>
                        </NavigationMenuItem>
                    {/each}
                </NavigationMenuList>
            </NavigationMenu>
        </div>

        <div class="ml-auto flex items-center gap-3">
            <ThemeToggle compact />

            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    {#snippet children(props)}
                        <Button
                            variant="ghost"
                            size="icon"
                            class="relative size-10 w-auto rounded-full p-1"
                            onclick={props.onclick}
                            aria-expanded={props['aria-expanded']}
                            data-state={props['data-state']}
                        >
                            <Avatar class="size-8 overflow-hidden rounded-full">
                                {#if auth.user?.avatar}
                                    <AvatarImage
                                        src={auth.user.avatar}
                                        alt={auth.user?.name}
                                    />
                                {/if}
                                <AvatarFallback
                                    class="rounded-full bg-[#E43D12]/15 font-semibold text-[#E43D12] dark:bg-[#E43D12]/25 dark:text-[#FFA2B6]"
                                >
                                    {getInitials(auth.user?.name ?? '')}
                                </AvatarFallback>
                            </Avatar>
                        </Button>
                    {/snippet}
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" class="w-56">
                    {#if auth.user}
                        <UserMenuContent user={auth.user} />
                    {/if}
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </div>

    {#if breadcrumbs.length > 1}
        <div class="flex w-full bg-[var(--surface-subtle)]/60">
            <div
                class="mx-auto flex h-11 w-full items-center justify-start px-4 text-muted-foreground md:max-w-7xl md:px-6"
            >
                <Breadcrumbs {breadcrumbs} />
            </div>
        </div>
    {/if}
</div>
