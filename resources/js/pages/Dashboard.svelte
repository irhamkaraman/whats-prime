<script module lang="ts">
    import { dashboard } from '@/routes';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowRight from '@lucide/svelte/icons/arrow-right';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import ReceiptText from '@lucide/svelte/icons/receipt-text';
    import Send from '@lucide/svelte/icons/send';
    import AppHead from '@/components/AppHead.svelte';
    import PageHeroHeader from '@/components/design/PageHeroHeader.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { Button } from '@/components/ui/button';
    import ApiUsageSnippetCard from '@/components/whatsapp/ApiUsageSnippetCard.svelte';
    import MessageLogTable from '@/components/whatsapp/MessageLogTable.svelte';
    import QuotaOverviewCards from '@/components/whatsapp/QuotaOverviewCards.svelte';
    import { formatCount, formatShortDate } from '@/lib/whatsappFormatters';
    import { index as apiKeysIndex } from '@/routes/api-keys';
    import { index as messagesIndex } from '@/routes/messages';
    import type {
        ApiKeyItem,
        MessageLogItem,
        QuotaSummary,
        QuotaTransactionItem,
        SharedGatewayInfo,
    } from '@/types';

    let {
        quotaSummary,
        apiKeys = [],
        sharedDevices = [],
        recentMessages,
        recentTransactions,
        wahaReachable,
    }: {
        quotaSummary: QuotaSummary;
        apiKeys?: ApiKeyItem[];
        sharedDevices?: SharedGatewayInfo[];
        recentMessages: MessageLogItem[];
        recentTransactions: QuotaTransactionItem[];
        wahaReachable: boolean;
    } = $props();

    const activeApiKeysCount = $derived(
        apiKeys.filter((item) => item.is_active).length,
    );
</script>

<AppHead title="Dashboard" />

<div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-5 py-8 sm:px-8 lg:gap-10 lg:px-12 lg:py-10">
    <PageHeroHeader
        eyebrow="Client Workspace"
        title="Messaging Overview"
        subtitle="Track your text and media quotas, manage scoped API keys, and monitor delivery across the shared WhatsApp gateway."
    >
        {#snippet actions()}
            <Button asChild variant="secondary" size="default">
                {#snippet children(props)}
                    <Link {...props} href={apiKeysIndex()}>
                        <KeyRound class="size-4" />
                        <span>Manage Keys</span>
                    </Link>
                {/snippet}
            </Button>
            <Button asChild variant="default" size="default">
                {#snippet children(props)}
                    <Link {...props} href={messagesIndex()}>
                        <Send class="size-4" />
                        <span>Send Message</span>
                    </Link>
                {/snippet}
            </Button>
        {/snippet}
    </PageHeroHeader>

    <QuotaOverviewCards
        {quotaSummary}
        {activeApiKeysCount}
        totalApiKeysCount={apiKeys.length}
        {sharedDevices}
        {wahaReachable}
    />

    <div class="grid gap-8 lg:grid-cols-2">
        <SurfaceCard tone="raised" padding="lg" class="flex min-w-0 flex-col gap-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="space-y-1">
                    <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                        Your API Keys
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Manage keys, per-key limits, and monitor usage
                    </p>
                </div>

                <Button asChild size="sm" variant="secondary">
                    {#snippet children(props)}
                        <Link {...props} href={apiKeysIndex()}>
                            <span>Manage Keys</span>
                            <ArrowRight class="size-4" />
                        </Link>
                    {/snippet}
                </Button>
            </div>

            {#if apiKeys.length === 0}
                <SurfaceCard tone="subtle" padding="lg" class="text-center">
                    <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                        <span
                            class="inline-flex size-11 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-muted-foreground"
                        >
                            <KeyRound class="size-5" />
                        </span>
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            No API Keys created yet. Open Manage Keys to create your first key.
                        </p>
                    </div>
                </SurfaceCard>
            {:else}
                <div class="space-y-3">
                    {#each apiKeys as key (key.id)}
                        <SurfaceCard
                            tone="subtle"
                            padding="sm"
                            class="flex flex-wrap items-center justify-between gap-3"
                        >
                            <div class="min-w-0 space-y-1">
                                <div class="truncate font-medium text-foreground">
                                    {key.name}
                                </div>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted-foreground">
                                    <code class="rounded-md bg-[var(--surface-raised)] px-1.5 py-0.5 font-mono text-foreground">
                                        {key.token_prefix}...
                                    </code>
                                    <span class="tabular-nums">
                                        Text: {formatCount(key.text_quota_used)}/{key.text_quota_limit !== null ? formatCount(key.text_quota_limit) : 'Unlimited'}
                                    </span>
                                    <span class="tabular-nums">
                                        Media: {formatCount(key.media_quota_used)}/{key.media_quota_limit !== null ? formatCount(key.media_quota_limit) : 'Unlimited'}
                                    </span>
                                </div>
                            </div>

                            <StatusPill
                                label={key.is_active ? 'Active' : 'Paused'}
                                variant={key.is_active ? 'success' : 'neutral'}
                            />
                        </SurfaceCard>
                    {/each}
                </div>
            {/if}
        </SurfaceCard>

        <SurfaceCard tone="raised" padding="lg" class="flex min-w-0 flex-col gap-6">
            <div class="space-y-1">
                <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                    Quota Ledger
                </h2>
                <p class="text-sm text-muted-foreground">
                    Latest quota grants, usage deductions, and refunds
                </p>
            </div>

            {#if recentTransactions.length === 0}
                <SurfaceCard tone="subtle" padding="lg" class="text-center">
                    <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                        <span
                            class="inline-flex size-11 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-muted-foreground"
                        >
                            <ReceiptText class="size-5" />
                        </span>
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            No quota transactions recorded yet.
                        </p>
                    </div>
                </SurfaceCard>
            {:else}
                <div class="space-y-3">
                    {#each recentTransactions as tx (tx.id)}
                        <SurfaceCard
                            tone="subtle"
                            padding="sm"
                            class="flex items-center justify-between gap-4"
                        >
                            <div class="min-w-0 space-y-1">
                                <div class="truncate text-sm font-medium text-foreground">
                                    {tx.description}
                                </div>
                                <div class="text-xs text-muted-foreground">
                                    {tx.quota_type.toUpperCase()} · {formatShortDate(tx.created_at)}
                                </div>
                            </div>

                            <div class="shrink-0 space-y-1 text-right">
                                <span
                                    class={tx.amount >= 0
                                        ? 'inline-flex rounded-full bg-[#E43D12]/12 px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-[#B92E0B] dark:bg-[#E43D12]/22 dark:text-[#FFA2B6]'
                                        : 'inline-flex rounded-full bg-[#EFB11D]/20 px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums text-[#8C6203] dark:bg-[#EFB11D]/20 dark:text-[#EFB11D]'}
                                >
                                    {tx.amount >= 0 ? `+${formatCount(tx.amount)}` : formatCount(tx.amount)}
                                </span>
                                <div class="font-mono text-xs tabular-nums text-muted-foreground">
                                    Bal: {formatCount(tx.balance_after)}
                                </div>
                            </div>
                        </SurfaceCard>
                    {/each}
                </div>
            {/if}
        </SurfaceCard>
    </div>

    <SurfaceCard tone="raised" padding="lg" class="min-w-0 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                    Recent Message Activity
                </h2>
                <p class="text-sm text-muted-foreground">
                    Latest inbound and outbound messages processed on your account
                </p>
            </div>

            <Button asChild size="sm" variant="secondary">
                {#snippet children(props)}
                    <Link {...props} href={messagesIndex()}>
                        <span>View All</span>
                        <ArrowRight class="size-4" />
                    </Link>
                {/snippet}
            </Button>
        </div>

        <MessageLogTable messages={recentMessages} />
    </SurfaceCard>

    <ApiUsageSnippetCard />
</div>
