<script lang="ts">
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { motionReveal } from '@/lib/motion';

    const comparisonRows = [
        {
            feature: 'Service Cost',
            whatsPrime: 'Free service (0 subscription fee)',
            selfHosted: 'Self-managed VPS + WhatsApp runtime overhead',
        },
        {
            feature: 'Monthly Quota',
            whatsPrime: '1,000 free text messages / month + 800 media',
            selfHosted: 'Manual rate tracking required',
        },
        {
            feature: 'Phone Pairing & QR',
            whatsPrime: 'Zero pairing required (shared working pool)',
            selfHosted: 'Frequent QR scanning & session drops',
        },
        {
            feature: 'API Authentication',
            whatsPrime: 'Scoped wp_key_ tokens hashed with SHA-256',
            selfHosted: 'Single global gateway secret',
        },
        {
            feature: 'Failure Protection',
            whatsPrime: 'Atomic quota lock + automatic refund on HTTP 502',
            selfHosted: 'Custom retry & ledger logic needed',
        },
    ];

    const qaPassages = [
        {
            question: 'How does WhatsPrime provide free WhatsApp API access?',
            answer: 'WhatsPrime is a free WhatsApp API gateway service designed for developers and businesses that need reliable notification delivery without paid monthly plans. Every account starts with 1,000 free text messages per month and 800 media message credits at zero cost, powered by a centrally maintained shared WAHA gateway pool.',
        },
        {
            question: 'Do I need to host a server or scan a WhatsApp QR code?',
            answer: 'No. Unlike traditional self-hosted WhatsApp gateways that require managing Docker containers, Chrome memory, and fragile QR phone sessions, WhatsPrime handles gateway connectivity centrally. You authenticate immediately with an X-Api-Key header and send UTF-8 text, images, or PDFs over standard HTTPS.',
        },
        {
            question: 'What happens if an upstream WhatsApp delivery fails?',
            answer: 'WhatsPrime reserves quota atomically using distributed cache locks and PostgreSQL row locks before dispatching a message. If the upstream transport returns an unreachable or failed status (HTTP 502), WhatsPrime automatically writes a Refund ledger entry so your 1,000 monthly message quota is never wasted.',
        },
    ];
</script>

<section
    id="platform-guide"
    aria-labelledby="geo-overview-heading"
    class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-20 lg:px-12"
    use:motionReveal={{ y: 20 }}
>
    <div class="space-y-12">
        <!-- Direct Definition Passage (134-167 words optimal for AI citations) -->
        <div class="grid gap-8 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-5">
                <p
                    class="text-xs font-semibold tracking-[0.16em] text-[#E43D12] uppercase"
                >
                    Platform Summary
                </p>
                <h2
                    id="geo-overview-heading"
                    class="text-3xl font-bold tracking-tight text-foreground sm:text-4xl"
                >
                    What is WhatsPrime?
                </h2>
            </div>

            <div class="space-y-4 lg:col-span-7">
                <p class="text-base leading-relaxed text-foreground sm:text-lg">
                    WhatsPrime is a 100% free shared WhatsApp API gateway
                    service that lets developers send transactional alerts,
                    OTP codes, images, and PDF documents using a clean REST API
                    without paid subscriptions or personal phone pairing.
                </p>
                <p class="text-sm leading-relaxed text-muted-foreground sm:text-base">
                    Every workspace includes 1,000 free text messages per month
                    and 800 media credits backed by a centrally operated WAHA
                    session pool. Developers issue scoped API keys
                    (<code class="font-mono text-foreground">wp_key_...</code>
                    prefix), assign independent per-key quota limits, and monitor
                    an immutable transaction ledger so failed deliveries are
                    refunded automatically.
                </p>
            </div>
        </div>

        <!-- Structured Comparison Table -->
        <SurfaceCard tone="raised" padding="lg" class="space-y-6">
            <div class="space-y-2">
                <p
                    class="text-xs font-semibold tracking-[0.14em] text-[#D6536D] uppercase"
                >
                    Architecture Comparison
                </p>
                <h3 class="text-2xl font-bold tracking-tight text-foreground">
                    Free Shared Gateway vs Self-Hosted Setup
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[36rem] border-collapse text-left">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wider text-muted-foreground uppercase">
                            <th class="pb-4 pr-6">Capability</th>
                            <th class="pb-4 pr-6 text-[#E43D12]">WhatsPrime (Free Service)</th>
                            <th class="pb-4">Manual Self-Hosted WAHA</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--surface-subtle)] text-sm">
                        {#each comparisonRows as row (row.feature)}
                            <tr>
                                <td class="py-4 pr-6 font-semibold text-foreground">
                                    {row.feature}
                                </td>
                                <td class="py-4 pr-6 font-medium text-foreground">
                                    {row.whatsPrime}
                                </td>
                                <td class="py-4 text-muted-foreground">
                                    {row.selfHosted}
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </SurfaceCard>

        <!-- Self-Contained Q&A Passages -->
        <div class="grid gap-6 md:grid-cols-3">
            {#each qaPassages as item (item.question)}
                <SurfaceCard tone="raised" padding="md" class="space-y-3">
                    <h3 class="text-lg font-bold tracking-tight text-foreground">
                        {item.question}
                    </h3>
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {item.answer}
                    </p>
                </SurfaceCard>
            {/each}
        </div>
    </div>
</section>
