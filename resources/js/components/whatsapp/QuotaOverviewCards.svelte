<script lang="ts">
    import FileImage from '@lucide/svelte/icons/file-image';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import MessageSquareText from '@lucide/svelte/icons/message-square-text';
    import Server from '@lucide/svelte/icons/server';
    import { Badge } from '@/components/ui/badge';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { quotaPercentage } from '@/lib/whatsappFormatters';
    import type { Device, QuotaSummary } from '@/types';

    let {
        quotaSummary,
        activeApiKeysCount,
        totalApiKeysCount,
        sharedDevices = [],
        wahaReachable = true,
    }: {
        quotaSummary: QuotaSummary;
        activeApiKeysCount: number;
        totalApiKeysCount: number;
        sharedDevices?: Device[];
        wahaReachable?: boolean;
    } = $props();

    const textPercent = $derived(
        quotaPercentage(quotaSummary.text_remaining, quotaSummary.text_total),
    );
    const mediaPercent = $derived(
        quotaPercentage(quotaSummary.media_remaining, quotaSummary.media_total),
    );
    const primaryGateway = $derived(sharedDevices[0] ?? null);
</script>

<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
    <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Text Quota</CardTitle>
            <MessageSquareText class="size-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
            <div class="text-2xl font-bold">
                {quotaSummary.text_remaining.toLocaleString('id-ID')}
                <span class="text-sm font-normal text-muted-foreground">
                    / {quotaSummary.text_total.toLocaleString('id-ID')}
                </span>
            </div>
            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-secondary">
                <div
                    class="h-full bg-primary transition-all"
                    style={`width: ${textPercent}%`}
                ></div>
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                Used: {quotaSummary.text_used.toLocaleString('id-ID')} messages
            </p>
        </CardContent>
    </Card>

    <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">Media & Document Quota</CardTitle>
            <FileImage class="size-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
            <div class="text-2xl font-bold">
                {quotaSummary.media_remaining.toLocaleString('id-ID')}
                <span class="text-sm font-normal text-muted-foreground">
                    / {quotaSummary.media_total.toLocaleString('id-ID')}
                </span>
            </div>
            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-secondary">
                <div
                    class="h-full bg-primary transition-all"
                    style={`width: ${mediaPercent}%`}
                ></div>
            </div>
            <p class="mt-2 text-xs text-muted-foreground">
                Used: {quotaSummary.media_used.toLocaleString('id-ID')} media items
            </p>
        </CardContent>
    </Card>

    <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">API Keys</CardTitle>
            <KeyRound class="size-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
            <div class="text-2xl font-bold">
                {activeApiKeysCount}
                <span class="text-sm font-normal text-muted-foreground">
                    / {totalApiKeysCount} total
                </span>
            </div>
            <CardDescription class="mt-2 text-xs">
                Active keys with per-key quota limits
            </CardDescription>
        </CardContent>
    </Card>

    <Card>
        <CardHeader class="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle class="text-sm font-medium">WhatsApp Gateway</CardTitle>
            <Server class="size-4 text-muted-foreground" />
        </CardHeader>
        <CardContent>
            <div class="flex items-center gap-2 pt-1">
                <Badge variant={primaryGateway ? 'default' : 'secondary'}>
                    {primaryGateway ? 'Gateway Active' : wahaReachable ? 'Waiting Admin' : 'Offline'}
                </Badge>
            </div>
            <CardDescription class="mt-3 text-xs">
                {primaryGateway ? 'Ready to send messages' : 'Managed by Administrator'}
            </CardDescription>
        </CardContent>
    </Card>
</div>
