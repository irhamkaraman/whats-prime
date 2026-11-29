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
    import AppHead from '@/components/AppHead.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import ApiUsageSnippetCard from '@/components/whatsapp/ApiUsageSnippetCard.svelte';
    import MessageLogTable from '@/components/whatsapp/MessageLogTable.svelte';
    import QuotaOverviewCards from '@/components/whatsapp/QuotaOverviewCards.svelte';
    import { formatShortDate } from '@/lib/whatsappFormatters';
    import { index as apiKeysIndex } from '@/routes/api-keys';
    import { index as messagesIndex } from '@/routes/messages';
    import type {
        ApiKeyItem,
        Device,
        MessageLogItem,
        QuotaSummary,
        QuotaTransactionItem,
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
        sharedDevices?: Device[];
        recentMessages: MessageLogItem[];
        recentTransactions: QuotaTransactionItem[];
        wahaReachable: boolean;
    } = $props();

    const activeApiKeysCount = $derived(
        apiKeys.filter((item) => item.is_active).length,
    );
</script>

<AppHead title="Dashboard" />

<div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
    <QuotaOverviewCards
        {quotaSummary}
        {activeApiKeysCount}
        totalApiKeysCount={apiKeys.length}
        {sharedDevices}
        {wahaReachable}
    />

    <div class="grid gap-6 lg:grid-cols-2">
        <Card>
            <CardHeader class="flex flex-row items-center justify-between">
                <div>
                    <CardTitle>Your API Keys</CardTitle>
                    <CardDescription>
                        Manage keys, set per-key limits, and monitor usage
                    </CardDescription>
                </div>
                <Button asChild size="sm" variant="outline">
                    {#snippet children(props)}
                        <Link {...props} href={apiKeysIndex()}>
                            Manage Keys
                            <ArrowRight class="ml-1 size-4" />
                        </Link>
                    {/snippet}
                </Button>
            </CardHeader>
            <CardContent>
                {#if apiKeys.length === 0}
                    <div class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground">
                        No API Keys created yet. Click Manage Keys to create your first API Key.
                    </div>
                {:else}
                    <div class="space-y-3">
                        {#each apiKeys as key (key.id)}
                            <div class="flex items-center justify-between rounded-lg border p-3">
                                <div>
                                    <div class="font-medium">{key.name}</div>
                                    <div class="text-xs text-muted-foreground">
                                        <code>{key.token_prefix}...</code>
                                        · Text: {key.text_quota_used}/{key.text_quota_limit ?? '∞'}
                                        · Media: {key.media_quota_used}/{key.media_quota_limit ?? '∞'}
                                    </div>
                                </div>
                                <Badge variant={key.is_active ? 'default' : 'secondary'}>
                                    {key.is_active ? 'Active' : 'Paused'}
                                </Badge>
                            </div>
                        {/each}
                    </div>
                {/if}
            </CardContent>
        </Card>

        <Card>
            <CardHeader>
                <CardTitle>Quota Ledger</CardTitle>
                <CardDescription>
                    Latest quota grants, usage deductions, and refunds
                </CardDescription>
            </CardHeader>
            <CardContent>
                {#if recentTransactions.length === 0}
                    <div class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground">
                        No quota transactions recorded yet.
                    </div>
                {:else}
                    <div class="space-y-2">
                        {#each recentTransactions as tx (tx.id)}
                            <div class="flex items-center justify-between rounded-md border px-3 py-2 text-sm">
                                <div class="min-w-0 pr-3">
                                    <div class="truncate font-medium">{tx.description}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {tx.quota_type.toUpperCase()} · {formatShortDate(tx.created_at)}
                                    </div>
                                </div>
                                <div class="text-right font-mono text-xs">
                                    <span class={tx.amount >= 0 ? 'text-emerald-600' : 'text-amber-600'}>
                                        {tx.amount >= 0 ? `+${tx.amount}` : tx.amount}
                                    </span>
                                    <div class="text-muted-foreground">Bal: {tx.balance_after}</div>
                                </div>
                            </div>
                        {/each}
                    </div>
                {/if}
            </CardContent>
        </Card>
    </div>

    <Card>
        <CardHeader class="flex flex-row items-center justify-between">
            <div>
                <CardTitle>Recent Message Activity</CardTitle>
                <CardDescription>
                    Latest inbound & outbound messages stored in PostgreSQL
                </CardDescription>
            </div>
            <Button asChild size="sm" variant="outline">
                {#snippet children(props)}
                    <Link {...props} href={messagesIndex()}>
                        View All
                        <ArrowRight class="ml-1 size-4" />
                    </Link>
                {/snippet}
            </Button>
        </CardHeader>
        <CardContent>
            <MessageLogTable messages={recentMessages} />
        </CardContent>
    </Card>

    <ApiUsageSnippetCard />
</div>
