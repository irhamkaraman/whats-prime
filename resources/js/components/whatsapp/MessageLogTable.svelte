<script lang="ts">
    import { Badge } from '@/components/ui/badge';
    import { formatShortDate } from '@/lib/whatsappFormatters';
    import type { MessageLogItem } from '@/types';

    let {
        messages,
    }: {
        messages: MessageLogItem[];
    } = $props();
</script>

{#if messages.length === 0}
    <div class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground">
        No messages logged yet.
    </div>
{:else}
    <div class="overflow-x-auto rounded-lg border">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
                <tr>
                    <th class="px-4 py-3">Time</th>
                    <th class="px-4 py-3">Direction</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Chat ID</th>
                    <th class="px-4 py-3">Content</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Quota</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                {#each messages as msg (msg.id)}
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-xs text-muted-foreground">
                            {formatShortDate(msg.created_at)}
                        </td>
                        <td class="px-4 py-3">
                            <Badge variant={msg.direction === 'outbound' ? 'secondary' : 'outline'}>
                                {msg.direction}
                            </Badge>
                        </td>
                        <td class="px-4 py-3 uppercase text-xs">{msg.message_type}</td>
                        <td class="px-4 py-3 font-mono text-xs">{msg.chat_id}</td>
                        <td class="max-w-xs truncate px-4 py-3">
                            {msg.body ?? msg.media_filename ?? msg.media_url ?? '-'}
                        </td>
                        <td class="px-4 py-3">
                            <Badge variant={msg.status === 'failed' ? 'destructive' : 'default'}>
                                {msg.status}
                            </Badge>
                        </td>
                        <td class="px-4 py-3 text-right font-mono text-xs">
                            {msg.quota_charged}
                        </td>
                    </tr>
                {/each}
            </tbody>
        </table>
    </div>
{/if}
