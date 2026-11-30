<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import BookOpen from '@lucide/svelte/icons/book-open';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import LayoutGrid from '@lucide/svelte/icons/layout-grid';
    import MessageSquare from '@lucide/svelte/icons/message-square';
    import ShieldCheck from '@lucide/svelte/icons/shield-check';
    import type { Snippet } from 'svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { toUrl } from '@/lib/utils';
    import { dashboard } from '@/routes';
    import { index as adminQuotasIndex } from '@/routes/admin/quotas';
    import { index as apiKeysIndex } from '@/routes/api-keys';
    import { index as docsIndex } from '@/routes/docs';
    import { index as messagesIndex } from '@/routes/messages';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const isAdmin = $derived(page.props.auth.user?.role === 'admin');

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
        {
            title: 'Documentation',
            href: docsIndex(),
            icon: BookOpen,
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

<Sidebar collapsible="icon" variant="inset">
    <SidebarHeader class="px-3 pt-4 pb-2">
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" class="rounded-2xl" asChild>
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={toUrl(dashboard())}
                            class={props.class}
                        >
                            <AppLogo />
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

    <SidebarContent>
        <NavMain items={mainNavItems} />
    </SidebarContent>

    <SidebarFooter>
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}
