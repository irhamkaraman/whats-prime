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
    import { adjust as adjustQuotaAction } from '@/actions/App/Http/Controllers/Admin/QuotaManagementController';
    import AppHead from '@/components/AppHead.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { Input } from '@/components/ui/input';
    import AdminWahaSessionsCard from '@/components/whatsapp/AdminWahaSessionsCard.svelte';
    import { formatShortDate } from '@/lib/whatsappFormatters';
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
</script>

<AppHead title="Admin Quotas" />

<div class="flex flex-1 flex-col gap-6 p-4 md:p-6">
    <AdminWahaSessionsCard
        {wahaSessions}
        {wahaBaseUrl}
        {wahaReachable}
    />

    <Card>
        <CardHeader>
            <CardTitle>User Quotas & Manual Adjustments</CardTitle>
            <CardDescription>
                Default Free Tier: 1 Device, 1,000 Text, 800 Media
            </CardDescription>
        </CardHeader>
        <CardContent>
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Devices</th>
                            <th class="px-4 py-3">Text Quota</th>
                            <th class="px-4 py-3">Media Quota</th>
                            <th class="px-4 py-3">Adjust</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        {#each users as item (item.id)}
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-medium">{item.name}</div>
                                    <div class="text-xs text-muted-foreground">
                                        {item.email} · {item.role}
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs">
                                    {item.devices_count} / {item.max_devices}
                                </td>
                                <td class="px-4 py-3 font-mono text-xs">
                                    {item.text_quota_remaining} / {item.text_quota_total}
                                </td>
                                <td class="px-4 py-3 font-mono text-xs">
                                    {item.media_quota_remaining} / {item.media_quota_total}
                                </td>
                                <td class="px-4 py-3">
                                    <Form
                                        {...adjustQuotaAction.form(item.id)}
                                        resetOnSuccess
                                        class="flex flex-wrap items-center gap-2"
                                    >
                                        {#snippet children({ processing })}
                                            <select
                                                name="quota_type"
                                                class="h-8 rounded-md border border-input bg-transparent px-2 text-xs"
                                            >
                                                <option value="text">Text</option>
                                                <option value="media">Media</option>
                                            </select>
                                            <Input
                                                name="delta"
                                                type="number"
                                                placeholder="+500"
                                                class="h-8 w-24 text-xs"
                                                required
                                            />
                                            <Input
                                                name="max_devices"
                                                type="number"
                                                placeholder="Max dev"
                                                class="h-8 w-24 text-xs"
                                            />
                                            <Input
                                                name="reason"
                                                placeholder="Reason"
                                                class="h-8 w-36 text-xs"
                                                required
                                            />
                                            <Button type="submit" size="sm" disabled={processing}>
                                                Apply
                                            </Button>
                                        {/snippet}
                                    </Form>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </CardContent>
    </Card>

    <Card>
        <CardHeader>
            <CardTitle>Recent Quota Audit Ledger</CardTitle>
        </CardHeader>
        <CardContent>
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">Time</th>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Action</th>
                            <th class="px-4 py-3">Delta</th>
                            <th class="px-4 py-3">Balance</th>
                            <th class="px-4 py-3">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        {#each transactions as tx (tx.id)}
                            <tr>
                                <td class="whitespace-nowrap px-4 py-2 text-xs text-muted-foreground">
                                    {formatShortDate(tx.created_at)}
                                </td>
                                <td class="px-4 py-2 text-xs">{tx.user_email ?? '-'}</td>
                                <td class="px-4 py-2 text-xs uppercase">{tx.quota_type}</td>
                                <td class="px-4 py-2 text-xs">{tx.transaction_type}</td>
                                <td class="px-4 py-2 font-mono text-xs">
                                    {tx.amount >= 0 ? `+${tx.amount}` : tx.amount}
                                </td>
                                <td class="px-4 py-2 font-mono text-xs">{tx.balance_after}</td>
                                <td class="px-4 py-2 text-xs">{tx.description}</td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </CardContent>
    </Card>
</div>
