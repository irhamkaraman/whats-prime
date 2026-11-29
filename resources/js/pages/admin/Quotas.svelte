<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as adminQuotasIndex } from '@/routes/admin/quotas';

    export const layout = {
        breadcrumbs: [
            { title: 'Dashboard', href: dashboard() },
            { title: 'Admin Quotas', href: adminQuotasIndex() },
        ],
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Activity from '@lucide/svelte/icons/activity';
    import History from '@lucide/svelte/icons/history';
    import Radio from '@lucide/svelte/icons/radio';
    import SlidersHorizontal from '@lucide/svelte/icons/sliders-horizontal';
    import Users from '@lucide/svelte/icons/users';
    import { adjust as adjustQuotaAction } from '@/actions/App/Http/Controllers/Admin/QuotaManagementController';
    import AppHead from '@/components/AppHead.svelte';
    import DataTableOrCards, {
        type DataColumn,
    } from '@/components/design/DataTableOrCards.svelte';
    import PageHeroHeader from '@/components/design/PageHeroHeader.svelte';
    import StatMetricCard from '@/components/design/StatMetricCard.svelte';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import TonalSelect, {
        type SelectOption,
    } from '@/components/design/TonalSelect.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import AdminWahaSessionsCard from '@/components/whatsapp/AdminWahaSessionsCard.svelte';
    import {
        formatCount,
        formatShortDate,
        quotaPercentage,
    } from '@/lib/whatsappFormatters';
    import type {
        AdminUserQuotaRow,
        QuotaTransactionItem,
        WahaLiveSession,
    } from '@/types';

    let {
        users,
        transactions,
        wahaReachable,
        wahaBaseUrl,
        wahaSessions,
    }: {
        users: AdminUserQuotaRow[];
        transactions: QuotaTransactionItem[];
        wahaReachable: boolean;
        wahaBaseUrl: string;
        wahaSessions: WahaLiveSession[];
    } = $props();

    const quotaTypeOptions: SelectOption[] = [
        { value: 'text', label: 'Text' },
        { value: 'media', label: 'Media' },
    ];

    let selectedQuotaTypes = $state<Record<number, string>>({});

    function getQuotaType(userId: number): string {
        return selectedQuotaTypes[userId] ?? 'text';
    }

    function setQuotaType(userId: number, value: string): void {
        selectedQuotaTypes = {
            ...selectedQuotaTypes,
            [userId]: value,
        };
    }

    const totalUsers = $derived(users.length);
    const adminCount = $derived(
        users.filter((item) => item.role === 'admin').length,
    );
    const clientCount = $derived(
        users.filter((item) => item.role === 'client').length,
    );
    const activeWahaSessions = $derived(
        wahaSessions.filter((session) => session.status === 'working').length,
    );
    const sharedSession = $derived(
        wahaSessions.find((session) => session.is_shared) ?? null,
    );
    const activeSessionRate = $derived(
        wahaSessions.length > 0
            ? Math.round((activeWahaSessions / wahaSessions.length) * 100)
            : 0,
    );

    const ledgerColumns: DataColumn[] = [
        { key: 'time', label: 'Timestamp' },
        { key: 'user', label: 'User Email' },
        { key: 'quota_type', label: 'Quota Type' },
        { key: 'action', label: 'Action' },
        { key: 'delta', label: 'Delta', align: 'right' },
        { key: 'balance', label: 'Balance After', align: 'right' },
        { key: 'description', label: 'Description' },
    ];

    function deltaPillClasses(tx: QuotaTransactionItem): string {
        if (tx.amount < 0) {
            return 'bg-[#D6536D]/16 text-[#A32944] dark:bg-[#D6536D]/22 dark:text-[#FFA2B6]';
        }

        if (
            tx.transaction_type === 'initial_grant' ||
            tx.transaction_type === 'refund'
        ) {
            return 'bg-[#EFB11D]/22 text-[#8C6203] dark:bg-[#EFB11D]/20 dark:text-[#EFB11D]';
        }

        if (tx.amount > 0) {
            return 'bg-[#E43D12]/14 text-[#B92E0B] dark:bg-[#E43D12]/22 dark:text-[#FFA2B6]';
        }

        return 'bg-[var(--surface-subtle)] text-muted-foreground';
    }

    function formatTransactionType(value: QuotaTransactionItem['transaction_type']): string {
        switch (value) {
            case 'initial_grant':
                return 'Initial Grant';
            case 'admin_adjustment':
                return 'Admin Adjustment';
            case 'refund':
                return 'Refund';
            default:
                return 'Usage';
        }
    }
</script>

<AppHead title="Admin Quotas" />

<div
    class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-5 py-8 sm:px-8 lg:gap-10 lg:px-12 lg:py-10"
>
    <PageHeroHeader
        eyebrow="Administration"
        title="Admin Quotas & Shared WAHA Gateway"
        subtitle="Manage live WAHA sessions, designate the active shared client gateway, adjust per-user message quotas, and audit every balance movement."
    />

    <section
        aria-label="Admin overview metrics"
        class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4"
    >
        <StatMetricCard
            label="Total Users"
            value={formatCount(totalUsers)}
            sublabel={`${formatCount(clientCount)} clients, ${formatCount(adminCount)} admins`}
            accent="vermilion"
            icon={Users}
        />

        <StatMetricCard
            label="Active WAHA Sessions"
            value={formatCount(activeWahaSessions)}
            sublabel={wahaReachable
                ? `${formatCount(wahaSessions.length)} live sessions detected`
                : 'WAHA server unreachable'}
            progress={wahaReachable ? activeSessionRate : 0}
            accent="gold"
            icon={Activity}
        />

        <StatMetricCard
            label="Shared Gateway Active"
            value={sharedSession ? 'Active' : 'Inactive'}
            sublabel={sharedSession
                ? (sharedSession.device_name ?? sharedSession.session_name)
                : 'No shared session designated'}
            accent="rose"
            icon={Radio}
        />

        <StatMetricCard
            label="Recent Audit Events"
            value={formatCount(transactions.length)}
            sublabel="Latest global ledger entries"
            accent="pink"
            icon={History}
        />
    </section>

    <section aria-label="WAHA Gateway Management">
        <AdminWahaSessionsCard
            {wahaSessions}
            {wahaBaseUrl}
            {wahaReachable}
        />
    </section>

    <section aria-label="User Quotas and Manual Adjustments" class="space-y-5">
        <div
            class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between"
        >
            <div class="space-y-1.5">
                <div class="flex items-center gap-2.5">
                    <span
                        class="inline-flex size-9 shrink-0 items-center justify-center rounded-2xl bg-[#D6536D]/14 text-[#D6536D] dark:bg-[#D6536D]/20"
                    >
                        <SlidersHorizontal class="size-4" />
                    </span>
                    <h2
                        class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl"
                    >
                        User Quotas &amp; Manual Adjustments
                    </h2>
                </div>
                <p class="text-sm text-muted-foreground">
                    Default Free Tier: 1,000 Text messages and 800 Media
                    messages. Positive or negative deltas are logged to the
                    audit ledger.
                </p>
            </div>
        </div>

        {#if users.length === 0}
            <SurfaceCard tone="raised" padding="lg" class="text-center">
                <p class="text-sm text-muted-foreground">
                    No user accounts registered yet.
                </p>
            </SurfaceCard>
        {:else}
            <!-- Desktop Spacious Table -->
            <SurfaceCard tone="raised" padding="none" class="hidden p-4 xl:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr
                                class="bg-[var(--surface-subtle)] text-xs font-semibold tracking-wider text-muted-foreground uppercase"
                            >
                                <th class="rounded-l-2xl px-4 py-3.5">
                                    User Account
                                </th>
                                <th class="px-4 py-3.5">Text Remaining / Total</th>
                                <th class="px-4 py-3.5">Media Remaining / Total</th>
                                <th class="rounded-r-2xl px-4 py-3.5">
                                    Manual Adjustment
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {#each users as item (item.id)}
                                <tr
                                    class="transition-colors odd:bg-[var(--surface-raised)] even:bg-[var(--surface-subtle)]/45 hover:bg-[var(--surface-subtle)]"
                                >
                                    <td class="rounded-l-2xl px-4 py-4 align-middle">
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="font-semibold text-foreground"
                                                >
                                                    {item.name}
                                                </span>
                                                <StatusPill
                                                    label={item.role === 'admin'
                                                        ? 'Admin'
                                                        : 'Client'}
                                                    variant={item.role === 'admin'
                                                        ? 'accent'
                                                        : 'neutral'}
                                                />
                                            </div>
                                            <div
                                                class="text-xs text-muted-foreground"
                                            >
                                                {item.email}
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 align-middle">
                                        <div class="space-y-1.5">
                                            <div
                                                class="font-mono text-xs font-semibold text-foreground tabular-nums"
                                            >
                                                {formatCount(
                                                    item.text_quota_remaining,
                                                )} / {formatCount(
                                                    item.text_quota_total,
                                                )}
                                            </div>
                                            <div
                                                class="h-1.5 w-28 overflow-hidden rounded-full bg-[var(--surface-elevated)]"
                                            >
                                                <div
                                                    class="h-full rounded-full bg-[#E43D12]"
                                                    style={`width: ${quotaPercentage(item.text_quota_remaining, item.text_quota_total)}%;`}
                                                ></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 align-middle">
                                        <div class="space-y-1.5">
                                            <div
                                                class="font-mono text-xs font-semibold text-foreground tabular-nums"
                                            >
                                                {formatCount(
                                                    item.media_quota_remaining,
                                                )} / {formatCount(
                                                    item.media_quota_total,
                                                )}
                                            </div>
                                            <div
                                                class="h-1.5 w-28 overflow-hidden rounded-full bg-[var(--surface-elevated)]"
                                            >
                                                <div
                                                    class="h-full rounded-full bg-[#D6536D]"
                                                    style={`width: ${quotaPercentage(item.media_quota_remaining, item.media_quota_total)}%;`}
                                                ></div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="rounded-r-2xl px-4 py-4 align-middle">
                                        <Form
                                            {...adjustQuotaAction.form(item.id)}
                                            resetOnSuccess={['delta', 'reason']}
                                            onSuccess={() =>
                                                setQuotaType(item.id, 'text')}
                                            options={{ preserveScroll: true }}
                                            class="space-y-2"
                                        >
                                            {#snippet children({
                                                errors,
                                                processing,
                                            })}
                                                <div
                                                    class="grid grid-cols-2 items-center gap-2.5 2xl:grid-cols-[8.5rem_6.5rem_minmax(11rem,1fr)_auto]"
                                                >
                                                    <TonalSelect
                                                        name="quota_type"
                                                        value={getQuotaType(
                                                            item.id,
                                                        )}
                                                        options={quotaTypeOptions}
                                                        onchange={(nextValue) =>
                                                            setQuotaType(
                                                                item.id,
                                                                nextValue,
                                                            )}
                                                    />
                                                    <Input
                                                        name="delta"
                                                        type="number"
                                                        min={-100000}
                                                        max={1000000}
                                                        placeholder="+500"
                                                        aria-label={`Quota delta for ${item.email}`}
                                                        required
                                                    />
                                                    <div
                                                        class="col-span-2 grid grid-cols-[1fr_auto] items-center gap-2.5 2xl:contents"
                                                    >
                                                        <Input
                                                            name="reason"
                                                            placeholder="Adjustment reason"
                                                            aria-label={`Adjustment reason for ${item.email}`}
                                                            minlength={3}
                                                            maxlength={255}
                                                            required
                                                        />
                                                        <Button
                                                            type="submit"
                                                            size="default"
                                                            disabled={processing}
                                                        >
                                                            Apply
                                                        </Button>
                                                    </div>
                                                </div>
                                                <InputError
                                                    message={errors.quota_type}
                                                />
                                                <InputError
                                                    message={errors.delta}
                                                />
                                                <InputError
                                                    message={errors.reason}
                                                />
                                            {/snippet}
                                        </Form>
                                    </td>
                                </tr>
                            {/each}
                        </tbody>
                    </table>
                </div>
            </SurfaceCard>

            <!-- Mobile & Tablet Stacked Cards -->
            <div class="grid gap-4 xl:hidden">
                {#each users as item (item.id)}
                    <SurfaceCard tone="raised" padding="none" class="p-5 sm:p-6">
                        <div class="space-y-5">
                            <div
                                class="flex flex-wrap items-start justify-between gap-3"
                            >
                                <div class="min-w-0 space-y-1">
                                    <div
                                        class="truncate text-base font-semibold text-foreground"
                                    >
                                        {item.name}
                                    </div>
                                    <div
                                        class="truncate text-xs text-muted-foreground"
                                    >
                                        {item.email}
                                    </div>
                                </div>
                                <StatusPill
                                    label={item.role === 'admin'
                                        ? 'Admin'
                                        : 'Client'}
                                    variant={item.role === 'admin'
                                        ? 'accent'
                                        : 'neutral'}
                                />
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <SurfaceCard
                                    tone="subtle"
                                    padding="sm"
                                    class="space-y-2"
                                >
                                    <div
                                        class="text-xs font-medium text-muted-foreground"
                                    >
                                        Text Remaining / Total
                                    </div>
                                    <div
                                        class="font-mono text-base font-semibold text-foreground tabular-nums"
                                    >
                                        {formatCount(item.text_quota_remaining)}
                                        / {formatCount(item.text_quota_total)}
                                    </div>
                                    <div
                                        class="h-1.5 w-full overflow-hidden rounded-full bg-[var(--surface-elevated)]"
                                    >
                                        <div
                                            class="h-full rounded-full bg-[#E43D12]"
                                            style={`width: ${quotaPercentage(item.text_quota_remaining, item.text_quota_total)}%;`}
                                        ></div>
                                    </div>
                                </SurfaceCard>

                                <SurfaceCard
                                    tone="subtle"
                                    padding="sm"
                                    class="space-y-2"
                                >
                                    <div
                                        class="text-xs font-medium text-muted-foreground"
                                    >
                                        Media Remaining / Total
                                    </div>
                                    <div
                                        class="font-mono text-base font-semibold text-foreground tabular-nums"
                                    >
                                        {formatCount(
                                            item.media_quota_remaining,
                                        )} / {formatCount(item.media_quota_total)}
                                    </div>
                                    <div
                                        class="h-1.5 w-full overflow-hidden rounded-full bg-[var(--surface-elevated)]"
                                    >
                                        <div
                                            class="h-full rounded-full bg-[#D6536D]"
                                            style={`width: ${quotaPercentage(item.media_quota_remaining, item.media_quota_total)}%;`}
                                        ></div>
                                    </div>
                                </SurfaceCard>
                            </div>

                            <Form
                                {...adjustQuotaAction.form(item.id)}
                                resetOnSuccess={['delta', 'reason']}
                                onSuccess={() => setQuotaType(item.id, 'text')}
                                options={{ preserveScroll: true }}
                                class="space-y-3"
                            >
                                {#snippet children({ errors, processing })}
                                    <div class="grid gap-3 sm:grid-cols-2">
                                        <div class="space-y-1.5">
                                            <TonalSelect
                                                name="quota_type"
                                                value={getQuotaType(item.id)}
                                                options={quotaTypeOptions}
                                                onchange={(nextValue) =>
                                                    setQuotaType(
                                                        item.id,
                                                        nextValue,
                                                    )}
                                            />
                                            <InputError
                                                message={errors.quota_type}
                                            />
                                        </div>
                                        <div class="space-y-1.5">
                                            <Input
                                                name="delta"
                                                type="number"
                                                min={-100000}
                                                max={1000000}
                                                placeholder="+500"
                                                aria-label={`Quota delta for ${item.email}`}
                                                required
                                            />
                                            <InputError
                                                message={errors.delta}
                                            />
                                        </div>
                                        <div
                                            class="space-y-1.5 sm:col-span-2"
                                        >
                                            <div
                                                class="grid gap-3 sm:grid-cols-[1fr_auto] sm:items-center"
                                            >
                                                <Input
                                                    name="reason"
                                                    placeholder="Adjustment reason"
                                                    aria-label={`Adjustment reason for ${item.email}`}
                                                    minlength={3}
                                                    maxlength={255}
                                                    required
                                                />
                                                <Button
                                                    type="submit"
                                                    size="default"
                                                    disabled={processing}
                                                    class="w-full sm:w-auto"
                                                >
                                                    Apply
                                                </Button>
                                            </div>
                                            <InputError
                                                message={errors.reason}
                                            />
                                        </div>
                                    </div>
                                {/snippet}
                            </Form>
                        </div>
                    </SurfaceCard>
                {/each}
            </div>
        {/if}
    </section>

    <section aria-label="Global Quota Audit Ledger" class="space-y-5">
        <div class="space-y-1.5">
            <h2
                class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl"
            >
                Global Quota Audit Ledger
            </h2>
            <p class="text-sm text-muted-foreground">
                Chronological trail of quota grants, message usage deductions,
                delivery refunds, and manual adjustments.
            </p>
        </div>

        <DataTableOrCards
            items={transactions}
            columns={ledgerColumns}
            keyField={(tx) => tx.id}
            emptyTitle="No audit events yet"
            emptyMessage="Quota transactions and manual adjustments will appear here automatically."
        >
            {#snippet row(tx)}
                <td
                    class="rounded-l-2xl px-4 py-3.5 text-xs whitespace-nowrap text-muted-foreground"
                >
                    {formatShortDate(tx.created_at)}
                </td>
                <td class="px-4 py-3.5 text-xs font-medium text-foreground">
                    {tx.user_email ?? '-'}
                </td>
                <td class="px-4 py-3.5">
                    <span
                        class="inline-flex rounded-full bg-[var(--surface-subtle)] px-2.5 py-0.5 text-xs font-medium text-foreground uppercase"
                    >
                        {tx.quota_type}
                    </span>
                </td>
                <td class="px-4 py-3.5 text-xs text-muted-foreground">
                    {formatTransactionType(tx.transaction_type)}
                </td>
                <td class="px-4 py-3.5 text-right">
                    <span
                        class={`inline-flex rounded-full px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums ${deltaPillClasses(tx)}`}
                    >
                        {tx.amount >= 0
                            ? `+${formatCount(tx.amount)}`
                            : formatCount(tx.amount)}
                    </span>
                </td>
                <td
                    class="px-4 py-3.5 text-right font-mono text-xs font-semibold text-foreground tabular-nums"
                >
                    {formatCount(tx.balance_after)}
                </td>
                <td
                    class="max-w-xs rounded-r-2xl px-4 py-3.5 text-xs text-muted-foreground"
                >
                    {tx.description}
                </td>
            {/snippet}

            {#snippet card(tx)}
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 space-y-0.5">
                            <div
                                class="truncate text-sm font-semibold text-foreground"
                            >
                                {tx.user_email ?? '-'}
                            </div>
                            <div class="text-xs text-muted-foreground">
                                {formatShortDate(tx.created_at)}
                            </div>
                        </div>
                        <span
                            class={`inline-flex shrink-0 rounded-full px-2.5 py-0.5 font-mono text-xs font-semibold tabular-nums ${deltaPillClasses(tx)}`}
                        >
                            {tx.amount >= 0
                                ? `+${formatCount(tx.amount)}`
                                : formatCount(tx.amount)}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span
                            class="inline-flex rounded-full bg-[var(--surface-subtle)] px-2.5 py-0.5 font-medium text-foreground uppercase"
                        >
                            {tx.quota_type}
                        </span>
                        <span class="text-muted-foreground">
                            {formatTransactionType(tx.transaction_type)}
                        </span>
                        <span
                            class="ml-auto font-mono font-semibold text-foreground tabular-nums"
                        >
                            Bal: {formatCount(tx.balance_after)}
                        </span>
                    </div>

                    <p class="text-xs leading-relaxed text-muted-foreground">
                        {tx.description}
                    </p>
                </div>
            {/snippet}
        </DataTableOrCards>
    </section>
</div>
