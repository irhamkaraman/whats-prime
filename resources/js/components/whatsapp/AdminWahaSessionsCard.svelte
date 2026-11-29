<script lang="ts">
    import { Form, router } from '@inertiajs/svelte';
    import CheckCircle2 from '@lucide/svelte/icons/check-circle-2';
    import Play from '@lucide/svelte/icons/play';
    import RefreshCw from '@lucide/svelte/icons/refresh-cw';
    import Square from '@lucide/svelte/icons/square';
    import {
        activate,
        deactivate,
        start,
        stop,
    } from '@/actions/App/Http/Controllers/Admin/WahaSessionController';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { Input } from '@/components/ui/input';
    import {
        deviceStatusLabel,
        deviceStatusVariant,
    } from '@/lib/whatsappFormatters';
    import type { WahaLiveSession } from '@/types';

    let {
        wahaSessions,
        wahaBaseUrl,
        wahaReachable,
    }: {
        wahaSessions: WahaLiveSession[];
        wahaBaseUrl: string;
        wahaReachable: boolean;
    } = $props();
</script>

<Card>
    <CardHeader class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <CardTitle>Live WAHA Sessions & Shared Gateway</CardTitle>
                <Badge variant={wahaReachable ? 'default' : 'destructive'}>
                    {wahaReachable ? 'WAHA Online' : 'WAHA Unreachable'}
                </Badge>
            </div>
            <CardDescription class="mt-1">
                Sessions detected from <code>{wahaBaseUrl}</code>. Activate any session so all clients can send messages immediately.
            </CardDescription>
        </div>

        <Button
            type="button"
            variant="outline"
            size="sm"
            onclick={() => router.reload({ only: ['wahaSessions', 'wahaReachable'] })}
        >
            <RefreshCw class="mr-1.5 size-4" />
            Refresh WAHA
        </Button>
    </CardHeader>

    <CardContent>
        {#if wahaSessions.length === 0}
            <div class="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground">
                No active sessions returned by WAHA server.
            </div>
        {:else}
            <div class="overflow-x-auto rounded-lg border">
                <table class="w-full text-left text-sm">
                    <thead class="border-b bg-muted/50 text-xs uppercase text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3">WAHA Session</th>
                            <th class="px-4 py-3">WhatsApp Account</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Client Access</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        {#each wahaSessions as session (session.session_name)}
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs font-medium">
                                        {session.session_name}
                                    </div>
                                    {#if session.device_name}
                                        <div class="text-xs text-muted-foreground">
                                            Label: {session.device_name}
                                        </div>
                                    {/if}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium">
                                        {session.push_name ?? 'WhatsApp Device'}
                                    </div>
                                    <div class="text-xs text-muted-foreground">
                                        {session.phone_number ? `+${session.phone_number}` : 'Not paired'}
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <Badge variant={deviceStatusVariant(session.status)}>
                                        {deviceStatusLabel(session.status)}
                                    </Badge>
                                </td>
                                <td class="px-4 py-3">
                                    {#if session.is_shared}
                                        <Badge variant="default">
                                            <CheckCircle2 class="mr-1 size-3" />
                                            Active Shared Gateway
                                        </Badge>
                                    {:else if session.owner_email}
                                        <span class="text-xs text-muted-foreground">
                                            Owned by {session.owner_email}
                                        </span>
                                    {:else}
                                        <span class="text-xs text-muted-foreground">
                                            Not shared yet
                                        </span>
                                    {/if}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        {#if session.status === 'stopped' || session.status === 'failed'}
                                            <Form {...start.form()}>
                                                {#snippet children({ processing })}
                                                    <input
                                                        type="hidden"
                                                        name="session_name"
                                                        value={session.session_name}
                                                    />
                                                    <Button type="submit" size="sm" variant="outline" disabled={processing}>
                                                        <Play class="mr-1 size-3.5" />
                                                        Start
                                                    </Button>
                                                {/snippet}
                                            </Form>
                                        {:else}
                                            <Form {...stop.form()}>
                                                {#snippet children({ processing })}
                                                    <input
                                                        type="hidden"
                                                        name="session_name"
                                                        value={session.session_name}
                                                    />
                                                    <Button type="submit" size="sm" variant="outline" disabled={processing}>
                                                        <Square class="mr-1 size-3.5" />
                                                        Stop
                                                    </Button>
                                                {/snippet}
                                            </Form>
                                        {/if}

                                        {#if session.is_shared}
                                            <Form {...deactivate.form()}>
                                                {#snippet children({ processing })}
                                                    <input
                                                        type="hidden"
                                                        name="session_name"
                                                        value={session.session_name}
                                                    />
                                                    <Button type="submit" size="sm" variant="secondary" disabled={processing}>
                                                        Disable Shared
                                                    </Button>
                                                {/snippet}
                                            </Form>
                                        {:else}
                                            <Form {...activate.form()} class="flex items-center gap-2">
                                                {#snippet children({ processing })}
                                                    <input
                                                        type="hidden"
                                                        name="session_name"
                                                        value={session.session_name}
                                                    />
                                                    <Input
                                                        name="name"
                                                        placeholder="Gateway label"
                                                        value={session.device_name ?? session.push_name ?? 'WhatsPrime Gateway'}
                                                        class="h-8 w-36 text-xs"
                                                    />
                                                    <Button type="submit" size="sm" disabled={processing}>
                                                        Activate for Clients
                                                    </Button>
                                                {/snippet}
                                            </Form>
                                        {/if}
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        {/if}
    </CardContent>
</Card>
