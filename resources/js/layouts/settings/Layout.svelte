<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import PageHeroHeader from '@/components/design/PageHeroHeader.svelte';
    import { Button } from '@/components/ui/button';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { toUrl } from '@/lib/utils';
    import { edit as editAppearance } from '@/routes/appearance';
    import { edit as editProfile } from '@/routes/profile';
    import { edit as editSecurity } from '@/routes/security';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const sidebarNavItems: NavItem[] = [
        {
            title: 'Profile',
            href: editProfile(),
        },
        {
            title: 'Security',
            href: editSecurity(),
        },
        {
            title: 'Appearance',
            href: editAppearance(),
        },
    ];

    const url = currentUrlState();
</script>

<div class="mx-auto w-full max-w-6xl space-y-10 px-5 py-8 md:px-8 md:py-10">
    <PageHeroHeader
        eyebrow="Account"
        title="Settings"
        subtitle="Manage your profile details, security credentials, and visual theme."
    />

    <div class="flex flex-col gap-10 lg:flex-row lg:gap-12">
        <aside class="w-full max-w-xl lg:w-52">
            <nav
                class="flex flex-row flex-wrap gap-2 lg:flex-col"
                aria-label="Settings"
            >
                {#each sidebarNavItems as item (toUrl(item.href))}
                    {@const active = url.isCurrentUrl(
                        item.href,
                        url.currentUrl,
                    )}
                    <Button
                        variant="ghost"
                        class="justify-start rounded-2xl px-4 py-2.5 lg:w-full {active
                            ? 'bg-[var(--surface-raised)] font-semibold text-foreground'
                            : 'text-muted-foreground hover:bg-[var(--surface-subtle)] hover:text-foreground'}"
                        asChild
                    >
                        {#snippet children(props)}
                            <Link href={toUrl(item.href)} class={props.class}>
                                {item.title}
                            </Link>
                        {/snippet}
                    </Button>
                {/each}
            </nav>
        </aside>

        <div class="flex-1 md:max-w-2xl">
            <section class="max-w-xl space-y-10">
                {@render children?.()}
            </section>
        </div>
    </div>
</div>
