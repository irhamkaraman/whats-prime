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
    import ChevronLeft from '@lucide/svelte/icons/chevron-left';
    import ChevronRight from '@lucide/svelte/icons/chevron-right';
    import AppHead from '@/components/AppHead.svelte';
    import PageHeroHeader from '@/components/design/PageHeroHeader.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import TonalSelect, {
        type SelectOption,
    } from '@/components/design/TonalSelect.svelte';
    import { Button } from '@/components/ui/button';
    import MessageLogTable from '@/components/whatsapp/MessageLogTable.svelte';
    import SendMessageCard from '@/components/whatsapp/SendMessageCard.svelte';
    import { formatCount } from '@/lib/whatsappFormatters';
    import { index as messagesRoute } from '@/routes/messages';
    import type {
        ApiKeyItem,
        MessageLogItem,
        QuotaSummary,
        SharedGatewayInfo,
    } from '@/types';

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
        sharedDevices?: SharedGatewayInfo[];
        apiKeys?: ApiKeyItem[];
        quotaSummary: QuotaSummary;
    } = $props();

    const direction = $derived(filters.direction ?? '');
    const type = $derived(filters.type ?? '');

    let selectedDirection = $state('');
    let selectedType = $state('');

    $effect(() => {
        selectedDirection = direction;
        selectedType = type;
    });

    const directionOptions: SelectOption[] = [
        { value: '', label: 'All Directions' },
        { value: 'outbound', label: 'Outbound' },
        { value: 'inbound', label: 'Inbound' },
    ];

    const typeOptions: SelectOption[] = [
        { value: '', label: 'All Types' },
        { value: 'text', label: 'Text' },
        { value: 'image', label: 'Image' },
        { value: 'document', label: 'Document' },
    ];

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

<div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-5 py-8 sm:px-8 lg:gap-10 lg:px-12 lg:py-10">
    <PageHeroHeader
        eyebrow="Messaging"
        title="Messages & Delivery Logs"
        subtitle="Send text, image, or document messages through the shared gateway and filter your delivery history."
    >
        {#snippet actions()}
            <StatusPill
                label={`${formatCount(quotaSummary.text_remaining)} Text · ${formatCount(quotaSummary.media_remaining)} Media`}
                variant="accent"
            />
        {/snippet}
    </PageHeroHeader>

    <SendMessageCard {sharedDevices} {apiKeys} />

    <SurfaceCard tone="raised" padding="lg" class="min-w-0 space-y-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="space-y-1">
                <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                    Message Logs ({formatCount(messages.total)})
                </h2>
                <p class="text-sm text-muted-foreground">
                    Remaining quota: {formatCount(quotaSummary.text_remaining)} text · {formatCount(quotaSummary.media_remaining)} media
                </p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 sm:gap-3 lg:w-auto lg:min-w-[22rem]">
                <TonalSelect
                    id="filter-direction"
                    bind:value={selectedDirection}
                    options={directionOptions}
                    onchange={(nextValue) => applyFilter(nextValue, selectedType)}
                />

                <TonalSelect
                    id="filter-type"
                    bind:value={selectedType}
                    options={typeOptions}
                    onchange={(nextValue) => applyFilter(selectedDirection, nextValue)}
                />
            </div>
        </div>

        <MessageLogTable messages={messages.data} />

        {#if messages.last_page > 1}
            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <span class="text-xs font-medium text-muted-foreground tabular-nums">
                    Page {messages.current_page} of {messages.last_page}
                </span>
                <div class="flex items-center gap-2.5">
                    <Button
                        size="sm"
                        variant="secondary"
                        disabled={messages.current_page <= 1}
                        onclick={() => goToPage(messages.current_page - 1)}
                    >
                        <ChevronLeft class="size-4" />
                        <span>Previous</span>
                    </Button>
                    <Button
                        size="sm"
                        variant="secondary"
                        disabled={messages.current_page >= messages.last_page}
                        onclick={() => goToPage(messages.current_page + 1)}
                    >
                        <span>Next</span>
                        <ChevronRight class="size-4" />
                    </Button>
                </div>
            </div>
        {/if}
    </SurfaceCard>
</div>
