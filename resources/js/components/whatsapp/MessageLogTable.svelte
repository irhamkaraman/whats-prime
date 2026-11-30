<script lang="ts">
    import DataTableOrCards, {
        type DataColumn,
    } from '@/components/design/DataTableOrCards.svelte';
    import { formatCount, formatShortDate } from '@/lib/whatsappFormatters';
    import type { MessageLogItem } from '@/types';

    let {
        messages,
    }: {
        messages: MessageLogItem[];
    } = $props();

    const columns: DataColumn[] = [
        { key: 'time', label: 'Time' },
        { key: 'direction', label: 'Direction' },
        { key: 'type', label: 'Type' },
        { key: 'chat_id', label: 'Chat ID' },
        { key: 'content', label: 'Content' },
        { key: 'status', label: 'Status' },
        { key: 'quota', label: 'Quota', align: 'right' },
    ];

    function messageStatusTextClass(status: MessageLogItem['status']): string {
        switch (status) {
            case 'sent':
            case 'delivered':
            case 'received':
                return 'text-emerald-700 dark:text-emerald-300';
            case 'queued':
                return 'text-[#9E7005] dark:text-[#EFB11D]';
            case 'failed':
                return 'text-[#B83254] dark:text-[#FFA2B6]';
            default:
                return 'text-muted-foreground';
        }
    }

    function messagePreview(msg: MessageLogItem): string {
        return msg.body ?? msg.media_filename ?? msg.media_url ?? '-';
    }
</script>

<DataTableOrCards
    items={messages}
    {columns}
    keyField={(item) => item.id}
    emptyTitle="No messages logged yet"
    emptyMessage="Messages sent through Quick Send or /api/v1 will appear here with real-time delivery status."
>
    {#snippet row(msg)}
        <td class="px-4 py-3.5 text-xs whitespace-nowrap text-muted-foreground first:rounded-l-2xl">
            {formatShortDate(msg.created_at)}
        </td>
        <td
            class={msg.direction === 'outbound'
                ? 'px-4 py-3.5 text-xs font-semibold text-[#E43D12]'
                : 'px-4 py-3.5 text-xs font-medium text-muted-foreground'}
        >
            {msg.direction === 'outbound' ? 'Outbound' : 'Inbound'}
        </td>
        <td class="px-4 py-3.5 text-xs font-medium uppercase text-foreground">
            {msg.message_type}
        </td>
        <td class="px-4 py-3.5 font-mono text-xs text-foreground">
            {msg.chat_id}
        </td>
        <td class="max-w-xs px-4 py-3.5">
            <div class="truncate text-sm text-foreground">
                {messagePreview(msg)}
            </div>
            {#if msg.api_key_name}
                <div class="mt-0.5 truncate text-xs text-muted-foreground">
                    Key: {msg.api_key_name}
                </div>
            {/if}
        </td>
        <td class={`px-4 py-3.5 text-xs font-semibold capitalize ${messageStatusTextClass(msg.status)}`}>
            {msg.status}
        </td>
        <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-foreground last:rounded-r-2xl">
            {formatCount(msg.quota_charged)}
        </td>
    {/snippet}

    {#snippet card(msg)}
        <div class="flex min-w-0 flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span
                        class={msg.direction === 'outbound'
                            ? 'font-semibold text-[#E43D12]'
                            : 'font-medium text-muted-foreground'}
                    >
                        {msg.direction === 'outbound' ? 'Outbound' : 'Inbound'}
                    </span>
                    <span class="font-medium uppercase text-muted-foreground">
                        {msg.message_type}
                    </span>
                </div>
                <span class={`font-semibold capitalize ${messageStatusTextClass(msg.status)}`}>
                    {msg.status}
                </span>
            </div>

            <div class="min-w-0 space-y-1">
                <div class="font-mono text-xs break-all text-muted-foreground">
                    {msg.chat_id}
                </div>
                <p class="text-sm leading-relaxed wrap-anywhere break-all text-foreground">
                    {messagePreview(msg)}
                </p>
                {#if msg.api_key_name}
                    <p class="truncate text-xs text-muted-foreground">
                        API Key: {msg.api_key_name}
                    </p>
                {/if}
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-xs text-muted-foreground">
                <span>{formatShortDate(msg.created_at)}</span>
                <span class="font-mono tabular-nums text-foreground">
                    Quota: {formatCount(msg.quota_charged)}
                </span>
            </div>
        </div>
    {/snippet}
</DataTableOrCards>
