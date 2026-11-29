<script lang="ts">
    import FileImage from '@lucide/svelte/icons/file-image';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import MessageSquareText from '@lucide/svelte/icons/message-square-text';
    import Radio from '@lucide/svelte/icons/radio';
    import StatMetricCard from '@/components/design/StatMetricCard.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { formatCount, quotaPercentage } from '@/lib/whatsappFormatters';
    import type { QuotaSummary, SharedGatewayInfo } from '@/types';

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
        sharedDevices?: SharedGatewayInfo[];
        wahaReachable?: boolean;
    } = $props();

    const textPercent = $derived(
        quotaPercentage(quotaSummary.text_remaining, quotaSummary.text_total),
    );
    const mediaPercent = $derived(
        quotaPercentage(quotaSummary.media_remaining, quotaSummary.media_total),
    );
    const isGatewayWorking = $derived(
        sharedDevices.some((device) => device.status === 'working'),
    );

    const gatewayLabel = $derived(
        isGatewayWorking
            ? 'Gateway Active'
            : wahaReachable
              ? 'Waiting Admin'
              : 'Offline',
    );

    const gatewayVariant = $derived<'success' | 'warning' | 'danger'>(
        isGatewayWorking ? 'success' : wahaReachable ? 'warning' : 'danger',
    );

    const gatewayDescription = $derived(
        isGatewayWorking
            ? 'Shared messaging service is online and ready'
            : wahaReachable
              ? 'Awaiting administrator service activation'
              : 'Messaging service temporarily unreachable',
    );
</script>

<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
    <StatMetricCard
        label="Text Quota"
        value={formatCount(quotaSummary.text_remaining)}
        sublabel={`${formatCount(quotaSummary.text_used)} used of ${formatCount(quotaSummary.text_total)} total`}
        progress={textPercent}
        accent="vermilion"
        icon={MessageSquareText}
        class="min-w-0"
    />

    <StatMetricCard
        label="Media & Document Quota"
        value={formatCount(quotaSummary.media_remaining)}
        sublabel={`${formatCount(quotaSummary.media_used)} used of ${formatCount(quotaSummary.media_total)} total`}
        progress={mediaPercent}
        accent="rose"
        icon={FileImage}
        class="min-w-0"
    />

    <StatMetricCard
        label="API Keys"
        value={formatCount(activeApiKeysCount)}
        sublabel={`${formatCount(totalApiKeysCount)} total keys with per-key quota limits`}
        accent="gold"
        icon={KeyRound}
        class="min-w-0"
    />

    <SurfaceCard tone="raised" padding="md" class="flex min-w-0 flex-col gap-5">
        <div class="flex items-start justify-between gap-4">
            <span class="text-sm font-medium text-muted-foreground">
                WhatsApp Gateway
            </span>
            <span
                class="inline-flex size-10 shrink-0 items-center justify-center rounded-2xl bg-[#FFA2B6]/24 text-[#B83254] dark:bg-[#FFA2B6]/16 dark:text-[#FFA2B6]"
            >
                <Radio class="size-5" />
            </span>
        </div>

        <div class="space-y-3">
            <div class="text-2xl font-semibold tracking-tight text-foreground sm:text-3xl">
                {gatewayLabel}
            </div>
            <div>
                <StatusPill
                    label={gatewayLabel}
                    variant={gatewayVariant}
                    pulse={isGatewayWorking}
                />
            </div>
            <p class="text-sm leading-relaxed text-muted-foreground">
                {gatewayDescription}
            </p>
        </div>
    </SurfaceCard>
</div>
