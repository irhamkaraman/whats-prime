<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as messagesIndex } from '@/routes/messages';

    export const layout = {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Messages', href: messagesIndex() },
        ],
    };
</script>

<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import MessageLogTable from '@/components/whatsapp/MessageLogTable.svelte';
    import SendMessageCard from '@/components/whatsapp/SendMessageCard.svelte';
    import { index as messagesRoute } from '@/routes/messages';
    import type { ApiKeyItem, Device, MessageLogItem, QuotaSummary } from '@/types';

    let {
        messages,
        filters,
        sharedDevices = [],
        apiKeys = [],
        quotaSummary,
    }: {
        messages: {
            data: MessageLogItem[];
            current_page: number;
            last_page: number;
            total: number;
        };
        filters: {
            direction: string;
            type: string;
        };
        sharedDevices?: Device[];
        apiKeys?: ApiKeyItem[];
        quotaSummary: QuotaSummary;
    } = $props();

    const direction = $derived(filters.direction ?? '');
    const type = $derived(filters.type ?? '');

    function applyFilter(nextDirection: string, nextType: string): void {
        router.get(
            messagesRoute.url(),
            {
                ...(nextDirection ? { direction: nextDirection } : {}),
                ...(nextType ? { type: nextType } : {}),
            },
            { preserveState: true, replace: true },
        );
    }

    function goToPage(pageNumber: number): void {
        router.get(
            messagesRoute.url(),
            {
                page: pageNumber,
                ...(direction ? { direction } : {}),
                ...(type ? { type } : {}),
            },
            { preserveState: true },
        );
    }
</script>

<AppHead title="Messages" />

<div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
    <SendMessageCard {sharedDevices} {apiKeys} />

    <Card>
        <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <CardTitle>Message Logs ({messages.total})</CardTitle>
                <CardDescription>
                    Remaining quota: {quotaSummary.text_remaining} text · {quotaSummary.media_remaining} media
                </CardDescription>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select
                    value={direction}
                    onchange={(e) => applyFilter(e.currentTarget.value, type)}
                    class="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                >
                    <option value="">All Directions</option>
                    <option value="outbound">Outbound</option>
                    <option value="inbound">Inbound</option>
                </select>

                <select
                    value={type}
                    onchange={(e) => applyFilter(direction, e.currentTarget.value)}
                    class="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                >
                    <option value="">All Types</option>
                    <option value="text">Text</option>
                    <option value="image">Image</option>
                    <option value="document">Document</option>
                </select>
            </div>
        </CardHeader>
        <CardContent class="space-y-4">
            <MessageLogTable messages={messages.data} />

            {#if messages.last_page > 1}
                <div class="flex items-center justify-between pt-2">
                    <span class="text-xs text-muted-foreground">
                        Page {messages.current_page} of {messages.last_page}
                    </span>
                    <div class="flex gap-2">
                        <Button
                            size="sm"
                            variant="outline"
                            disabled={messages.current_page <= 1}
                            onclick={() => goToPage(messages.current_page - 1)}
                        >
                            Previous
                        </Button>
                        <Button
                            size="sm"
                            variant="outline"
                            disabled={messages.current_page >= messages.last_page}
                            onclick={() => goToPage(messages.current_page + 1)}
                        >
                            Next
                        </Button>
                    </div>
                </div>
            {/if}
        </CardContent>
    </Card>
</div>
