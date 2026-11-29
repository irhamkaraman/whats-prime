<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as apiKeysIndex } from '@/routes/api-keys';

    export const layout = {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'API Keys', href: apiKeysIndex() },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import ApiKeyManagerCard from '@/components/whatsapp/ApiKeyManagerCard.svelte';
    import ApiUsageSnippetCard from '@/components/whatsapp/ApiUsageSnippetCard.svelte';
    import SendMessageCard from '@/components/whatsapp/SendMessageCard.svelte';
    import type { ApiKeyItem, Device, QuotaSummary } from '@/types';

    let {
        apiKeys,
        sharedDevices = [],
        quotaSummary,
        revealedApiKey = null,
    }: {
        apiKeys: ApiKeyItem[];
        sharedDevices?: Device[];
        quotaSummary: QuotaSummary;
        revealedApiKey?: { id: string; name: string; token: string } | null;
    } = $props();
</script>

<AppHead title="API Keys" />

<div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
    <ApiKeyManagerCard
        {apiKeys}
        {quotaSummary}
        {revealedApiKey}
    />

    <SendMessageCard {sharedDevices} {apiKeys} />

    <ApiUsageSnippetCard />
</div>
