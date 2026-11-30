<script lang="ts">
    import { Form, router } from '@inertiajs/svelte';
    import CheckCircle2 from '@lucide/svelte/icons/check-circle-2';
    import Phone from '@lucide/svelte/icons/phone';
    import Play from '@lucide/svelte/icons/play';
    import PowerOff from '@lucide/svelte/icons/power-off';
    import Radio from '@lucide/svelte/icons/radio';
    import RefreshCw from '@lucide/svelte/icons/refresh-cw';
    import Server from '@lucide/svelte/icons/server';
    import Square from '@lucide/svelte/icons/square';
    import {
        activate,
        deactivate,
        start,
        stop,
    } from '@/actions/App/Http/Controllers/Admin/WahaSessionController';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { deviceStatusLabel } from '@/lib/whatsappFormatters';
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

    let isRefreshing = $state(false);

    function handleRefresh(): void {
        isRefreshing = true;
        router.reload({
            only: ['wahaSessions', 'wahaReachable'],
            onFinish: () => {
                isRefreshing = false;
            },
        });
    }
</script>

<SurfaceCard tone="raised" padding="none" class="p-6 sm:p-8">
    <div class="space-y-6">
        <div
            class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between"
        >
            <div class="min-w-0 space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <span
                        class="inline-flex size-10 shrink-0 items-center justify-center rounded-2xl bg-[#E43D12]/12 text-[#E43D12] dark:bg-[#E43D12]/20"
                    >
                        <Server class="size-5" />
                    </span>
                    <h2
                        class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl"
                    >
                        Live WAHA Sessions &amp; Shared Gateway
                    </h2>
                    <span
                        class={wahaReachable
                            ? 'text-xs font-semibold text-emerald-700 dark:text-emerald-300'
                            : 'text-xs font-semibold text-[#B83254] dark:text-[#FFA2B6]'}
                    >
                        {wahaReachable ? 'Connected' : 'Unreachable'}
                    </span>
                </div>

                <p class="max-w-3xl text-sm leading-relaxed text-muted-foreground">
                    Sessions discovered from
                    <code
                        class="mx-1 inline-block rounded-lg bg-[var(--surface-subtle)] px-2.5 py-0.5 font-mono text-xs break-all text-foreground"
                    >
                        {wahaBaseUrl}
                    </code>. Start or stop engine sessions and designate an active
                    shared gateway for all client workspaces.
                </p>
            </div>

            <Button
                type="button"
                variant="secondary"
                size="default"
                disabled={isRefreshing}
                onclick={handleRefresh}
                class="w-full shrink-0 sm:w-auto"
            >
                <RefreshCw
                    class={isRefreshing ? 'size-4 animate-spin' : 'size-4'}
                />
                <span>{isRefreshing ? 'Refreshing...' : 'Refresh WAHA'}</span>
            </Button>
        </div>

        {#if wahaSessions.length === 0}
            <SurfaceCard tone="subtle" padding="lg" class="text-center">
                <div class="mx-auto flex max-w-md flex-col items-center gap-3">
                    <span
                        class="inline-flex size-12 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-muted-foreground"
                    >
                        <Radio class="size-5" />
                    </span>
                    <h3 class="text-base font-semibold text-foreground">
                        No live WAHA sessions found
                    </h3>
                    <p class="text-sm text-muted-foreground">
                        {wahaReachable
                            ? 'No active sessions were returned by the WAHA server. Create or start a session in WAHA, then refresh.'
                            : 'WAHA server is currently unreachable. Verify the WAHA container status and refresh.'}
                    </p>
                </div>
            </SurfaceCard>
        {:else}
            <div class="grid gap-4">
                {#each wahaSessions as session (session.session_name)}
                    <SurfaceCard
                        tone={session.is_shared ? 'gradient' : 'subtle'}
                        padding="none"
                        class="p-5 sm:p-6"
                    >
                        <div
                            class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between"
                        >
                            <div class="min-w-0 space-y-3">
                                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                    <span
                                        class="rounded-xl bg-[var(--surface-raised)] px-3 py-1 font-mono text-xs font-semibold break-all text-foreground"
                                    >
                                        {session.session_name}
                                    </span>

                                    <span
                                        class={session.status === 'working'
                                            ? 'text-xs font-semibold text-emerald-700 dark:text-emerald-300'
                                            : session.status === 'failed'
                                              ? 'text-xs font-semibold text-[#B83254] dark:text-[#FFA2B6]'
                                              : 'text-xs font-medium text-muted-foreground'}
                                    >
                                        {deviceStatusLabel(session.status)}
                                    </span>

                                    {#if session.is_shared}
                                        <span class="text-xs font-semibold text-[#E43D12]">
                                            Active Shared Gateway
                                        </span>
                                    {/if}
                                </div>

                                <div
                                    class="grid gap-2 text-sm sm:grid-cols-2 sm:gap-x-8"
                                >
                                    <div class="min-w-0 space-y-0.5">
                                        <div
                                            class="truncate font-semibold text-foreground"
                                        >
                                            {session.push_name ??
                                                'WhatsApp Device'}
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 font-mono text-xs text-muted-foreground"
                                        >
                                            <Phone class="size-3.5 shrink-0" />
                                            <span class="truncate">
                                                {session.phone_number
                                                    ? `+${session.phone_number}`
                                                    : 'Not paired'}
                                            </span>
                                        </div>
                                    </div>

                                    <div
                                        class="min-w-0 space-y-0.5 text-xs text-muted-foreground"
                                    >
                                        {#if session.device_name}
                                            <div class="truncate">
                                                Label:
                                                <span
                                                    class="font-medium text-foreground"
                                                >
                                                    {session.device_name}
                                                </span>
                                            </div>
                                        {/if}
                                        <div class="truncate">
                                            {#if session.is_shared}
                                                <span
                                                    class="inline-flex items-center gap-1 font-medium text-foreground"
                                                >
                                                    <CheckCircle2
                                                        class="size-3.5 text-[#E43D12]"
                                                    />
                                                    Shared with all clients
                                                </span>
                                            {:else if session.owner_email}
                                                Owned by {session.owner_email}
                                            {:else}
                                                Not designated as shared gateway
                                            {/if}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center xl:justify-end"
                            >
                                {#if session.status === 'stopped' || session.status === 'failed'}
                                    <Form
                                        {...start.form()}
                                        options={{ preserveScroll: true }}
                                        class="space-y-1.5"
                                    >
                                        {#snippet children({
                                            errors,
                                            processing,
                                        })}
                                            <input
                                                type="hidden"
                                                name="session_name"
                                                value={session.session_name}
                                            />
                                            <Button
                                                type="submit"
                                                variant="secondary"
                                                size="default"
                                                disabled={processing}
                                                class="w-full bg-[var(--surface-raised)] hover:bg-[var(--surface-elevated)] sm:w-auto"
                                            >
                                                <Play class="size-4" />
                                                <span>Start</span>
                                            </Button>
                                            <InputError
                                                message={errors.session_name}
                                            />
                                        {/snippet}
                                    </Form>
                                {:else}
                                    <Form
                                        {...stop.form()}
                                        options={{ preserveScroll: true }}
                                        class="space-y-1.5"
                                    >
                                        {#snippet children({
                                            errors,
                                            processing,
                                        })}
                                            <input
                                                type="hidden"
                                                name="session_name"
                                                value={session.session_name}
                                            />
                                            <Button
                                                type="submit"
                                                variant="secondary"
                                                size="default"
                                                disabled={processing}
                                                class="w-full bg-[var(--surface-raised)] hover:bg-[var(--surface-elevated)] sm:w-auto"
                                            >
                                                <Square class="size-4" />
                                                <span>Stop</span>
                                            </Button>
                                            <InputError
                                                message={errors.session_name}
                                            />
                                        {/snippet}
                                    </Form>
                                {/if}

                                {#if session.is_shared}
                                    <Form
                                        {...deactivate.form()}
                                        options={{ preserveScroll: true }}
                                        class="space-y-1.5"
                                    >
                                        {#snippet children({
                                            errors,
                                            processing,
                                        })}
                                            <input
                                                type="hidden"
                                                name="session_name"
                                                value={session.session_name}
                                            />
                                            <Button
                                                type="submit"
                                                variant="destructive"
                                                size="default"
                                                disabled={processing}
                                                class="w-full sm:w-auto"
                                            >
                                                <PowerOff class="size-4" />
                                                <span>Deactivate Shared</span>
                                            </Button>
                                            <InputError
                                                message={errors.session_name}
                                            />
                                        {/snippet}
                                    </Form>
                                {:else}
                                    <Form
                                        {...activate.form()}
                                        options={{ preserveScroll: true }}
                                        class="space-y-1.5"
                                    >
                                        {#snippet children({
                                            errors,
                                            processing,
                                        })}
                                            <div
                                                class="flex flex-col gap-2.5 sm:flex-row sm:items-center"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="session_name"
                                                    value={session.session_name}
                                                />
                                                <Input
                                                    name="name"
                                                    minlength={2}
                                                    maxlength={100}
                                                    placeholder="Gateway label"
                                                    aria-label={`Gateway label for ${session.session_name}`}
                                                    value={session.device_name ??
                                                        session.push_name ??
                                                        'WhatsPrime Gateway'}
                                                    class="w-full bg-[var(--surface-raised)] sm:w-48"
                                                />
                                                <Button
                                                    type="submit"
                                                    variant="default"
                                                    size="default"
                                                    disabled={processing}
                                                    class="w-full sm:w-auto"
                                                >
                                                    <CheckCircle2
                                                        class="size-4"
                                                    />
                                                    <span>Activate Shared</span>
                                                </Button>
                                            </div>
                                            <InputError
                                                message={errors.name ??
                                                    errors.session_name}
                                            />
                                        {/snippet}
                                    </Form>
                                {/if}
                            </div>
                        </div>
                    </SurfaceCard>
                {/each}
            </div>
        {/if}
    </div>
</SurfaceCard>
