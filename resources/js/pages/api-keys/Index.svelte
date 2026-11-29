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
    import PageHeroHeader from '@/components/design/PageHeroHeader.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import ApiKeyManagerCard from '@/components/whatsapp/ApiKeyManagerCard.svelte';
    import ApiUsageSnippetCard from '@/components/whatsapp/ApiUsageSnippetCard.svelte';
    import SendMessageCard from '@/components/whatsapp/SendMessageCard.svelte';
    import { formatCount } from '@/lib/whatsappFormatters';
    import type { ApiKeyItem, QuotaSummary, SharedGatewayInfo } from '@/types';

    let {
        apiKeys,
        sharedDevices = [],
        quotaSummary,
        revealedApiKey = null,
    }: {
        apiKeys: ApiKeyItem[];
        sharedDevices?: SharedGatewayInfo[];
        quotaSummary: QuotaSummary;
        revealedApiKey?: { id: string; name: string; token: string } | null;
    } = $props();
</script>

<AppHead title="API Keys" />

<div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-5 py-8 sm:px-8 lg:gap-10 lg:px-12 lg:py-10">
    <PageHeroHeader
        eyebrow="API Access"
        title="API Keys & Integration"
        subtitle="Generate scoped API keys, configure per-key quota limits, test live message sending, and copy /api/v1 snippets."
    >
        {#snippet actions()}
            <StatusPill
                label={`${formatCount(quotaSummary.text_remaining)} Text · ${formatCount(quotaSummary.media_remaining)} Media`}
                variant="accent"
            />
        {/snippet}
    </PageHeroHeader>

    <ApiKeyManagerCard
        {apiKeys}
        {quotaSummary}
        {revealedApiKey}
    />

    <SendMessageCard {sharedDevices} {apiKeys} />

    <ApiUsageSnippetCard />
</div>
