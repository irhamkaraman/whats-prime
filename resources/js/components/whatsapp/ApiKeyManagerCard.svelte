<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Check from '@lucide/svelte/icons/check';
    import Copy from '@lucide/svelte/icons/copy';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import Plus from '@lucide/svelte/icons/plus';
    import RefreshCw from '@lucide/svelte/icons/refresh-cw';
    import Save from '@lucide/svelte/icons/save';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import { onDestroy } from 'svelte';
    import { toast } from 'svelte-sonner';
    import {
        destroy as destroyApiKey,
        rotate as rotateApiKey,
        store as storeApiKey,
        update as updateApiKey,
    } from '@/actions/App/Http/Controllers/ApiKeyController';
    import ConfirmDialog from '@/components/design/ConfirmDialog.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import TonalSelect, {
        type SelectOption,
    } from '@/components/design/TonalSelect.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { useClipboard } from '@/composables/useClipboard.svelte';
    import { formatCount, formatShortDate } from '@/lib/whatsappFormatters';
    import type { ApiKeyItem, QuotaSummary } from '@/types';

    let {
        apiKeys,
        quotaSummary,
        revealedApiKey = null,
    }: {
        apiKeys: ApiKeyItem[];
        quotaSummary: QuotaSummary;
        revealedApiKey?: { id: string; name: string; token: string } | null;
    } = $props();

    const clipboard = useClipboard();

    let keyStatusDrafts = $state<Record<string, string>>({});

    onDestroy(() => {
        clipboard.destroy();
    });

    const statusOptions: SelectOption[] = [
        { value: '1', label: 'Active' },
        { value: '0', label: 'Paused' },
    ];

    async function copyToken(token: string): Promise<void> {
        const ok = await clipboard.copy(token);
        if (ok) {
            toast.success('API Key copied to clipboard.');
        } else {
            toast.error('Unable to copy API Key.');
        }
    }
</script>

<div class="space-y-8">
    <SurfaceCard tone="raised" padding="lg" class="min-w-0 space-y-6">
        <div class="space-y-1.5">
            <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                Create API Key
            </h2>
            <p class="text-sm leading-relaxed text-muted-foreground">
                Account balance: {formatCount(quotaSummary.text_remaining)} text and {formatCount(quotaSummary.media_remaining)} media. Optionally enforce per-key quota limits below.
            </p>
        </div>

        <Form
            {...storeApiKey.form()}
            resetOnSuccess
            options={{ preserveScroll: true }}
            class="grid gap-5 md:grid-cols-4 md:items-end"
        >
            {#snippet children({ errors, processing })}
                <div class="space-y-2 md:col-span-2">
                    <Label for="key-name">Key Name</Label>
                    <Input
                        id="key-name"
                        name="name"
                        placeholder="Production App or Notification Bot"
                        required
                    />
                    <InputError message={errors.name} />
                </div>

                <div class="space-y-2">
                    <Label for="key-text-limit">Text Limit (Optional)</Label>
                    <Input
                        id="key-text-limit"
                        name="text_quota_limit"
                        type="number"
                        min="0"
                        placeholder="Unlimited"
                    />
                    <InputError message={errors.text_quota_limit} />
                </div>

                <div class="space-y-2">
                    <Label for="key-media-limit">Media Limit (Optional)</Label>
                    <Input
                        id="key-media-limit"
                        name="media_quota_limit"
                        type="number"
                        min="0"
                        placeholder="Unlimited"
                    />
                    <InputError message={errors.media_quota_limit} />
                </div>

                <div class="pt-1 md:col-span-4">
                    <Button type="submit" size="lg" disabled={processing}>
                        <Plus class="size-4" />
                        <span>{processing ? 'Generating...' : 'Generate API Key'}</span>
                    </Button>
                </div>
            {/snippet}
        </Form>
    </SurfaceCard>

    {#if revealedApiKey}
        <SurfaceCard tone="gradient" padding="md" class="min-w-0 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span
                        class="inline-flex size-10 shrink-0 items-center justify-center rounded-2xl bg-[#E43D12]/16 text-[#E43D12]"
                    >
                        <KeyRound class="size-5" />
                    </span>
                    <div class="space-y-1">
                        <h3 class="text-base font-semibold text-foreground">
                            Save API Key "{revealedApiKey.name}" Now
                        </h3>
                        <p class="text-xs leading-relaxed text-muted-foreground">
                            This full token is displayed only once. Copy and store it securely before leaving this view.
                        </p>
                    </div>
                </div>

                <Button
                    type="button"
                    size="sm"
                    variant="default"
                    onclick={() => copyToken(revealedApiKey.token)}
                >
                    {#if clipboard.copied}
                        <Check class="size-3.5" />
                        <span>Copied</span>
                    {:else}
                        <Copy class="size-3.5" />
                        <span>Copy Token</span>
                    {/if}
                </Button>
            </div>

            <code
                class="block w-full overflow-x-auto rounded-2xl bg-[#1E1B18] px-4 py-3 font-mono text-xs break-all text-[#F4F1EA] sm:text-sm"
            >
                {revealedApiKey.token}
            </code>
        </SurfaceCard>
    {/if}

    <SurfaceCard tone="subtle" padding="lg" class="min-w-0 space-y-6">
        <div class="space-y-1.5">
            <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                Your API Keys & Quota Controls
            </h2>
            <p class="text-sm leading-relaxed text-muted-foreground">
                Requests authenticated with an API key deduct from your account quota and count toward the key's configured cap.
            </p>
        </div>

        {#if apiKeys.length === 0}
            <SurfaceCard tone="raised" padding="lg" class="text-center">
                <div class="mx-auto flex max-w-md flex-col items-center gap-3">
                    <span
                        class="inline-flex size-12 items-center justify-center rounded-2xl bg-[var(--surface-subtle)] text-muted-foreground"
                    >
                        <KeyRound class="size-5" />
                    </span>
                    <h3 class="text-base font-semibold text-foreground">
                        No API Keys created yet
                    </h3>
                    <p class="text-sm text-muted-foreground">
                        Generate your first API key above to start authenticating against /api/v1.
                    </p>
                </div>
            </SurfaceCard>
        {:else}
            <div class="space-y-5">
                {#each apiKeys as key (key.id)}
                    <SurfaceCard tone="raised" padding="md" class="min-w-0 space-y-6">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                            <div class="min-w-0 space-y-2">
                                <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                    <h3 class="text-lg font-semibold text-foreground">
                                        {key.name}
                                    </h3>
                                    <span
                                        class={key.is_active
                                            ? 'text-xs font-semibold text-emerald-700 dark:text-emerald-300'
                                            : 'text-xs font-medium text-muted-foreground'}
                                    >
                                        {key.is_active ? 'Active' : 'Paused'}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground">
                                    <span>
                                        Prefix:
                                        <code class="rounded-md bg-[var(--surface-subtle)] px-1.5 py-0.5 font-mono text-foreground">
                                            {key.token_prefix}...
                                        </code>
                                    </span>
                                    <span class="tabular-nums">
                                        Text: {formatCount(key.text_quota_used)} / {key.text_quota_limit !== null ? formatCount(key.text_quota_limit) : 'Unlimited'}
                                    </span>
                                    <span class="tabular-nums">
                                        Media: {formatCount(key.media_quota_used)} / {key.media_quota_limit !== null ? formatCount(key.media_quota_limit) : 'Unlimited'}
                                    </span>
                                    <span>
                                        Last used: {formatShortDate(key.last_used_at)}
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <Form
                                    {...rotateApiKey.form(key.id)}
                                    options={{ preserveScroll: true }}
                                >
                                    {#snippet children({ processing })}
                                        <Button
                                            type="submit"
                                            size="sm"
                                            variant="secondary"
                                            disabled={processing}
                                        >
                                            <RefreshCw class="size-3.5" />
                                            <span>Rotate</span>
                                        </Button>
                                    {/snippet}
                                </Form>

                                <ConfirmDialog
                                    title={`Delete API Key "${key.name}"?`}
                                    description="Integrations authenticating with this key will stop working immediately. Existing message logs remain preserved."
                                    confirmLabel="Delete Key"
                                    destructive
                                    confirmForm={destroyApiKey.form(key.id)}
                                >
                                    {#snippet trigger({ openDialog })}
                                        <Button
                                            type="button"
                                            size="sm"
                                            variant="destructive"
                                            onclick={openDialog}
                                            aria-label={`Delete ${key.name}`}
                                        >
                                            <Trash2 class="size-3.5" />
                                            <span>Delete</span>
                                        </Button>
                                    {/snippet}
                                </ConfirmDialog>
                            </div>
                        </div>

                        <Form
                            {...updateApiKey.form(key.id)}
                            options={{ preserveScroll: true }}
                            onSuccess={() => {
                                delete keyStatusDrafts[key.id];
                            }}
                            class="grid gap-4 pt-2 sm:grid-cols-2 lg:grid-cols-4 lg:items-end"
                        >
                            {#snippet children({ errors, processing })}
                                <div class="space-y-1.5">
                                    <Label for={`key-name-${key.id}`} class="text-xs">
                                        Name
                                    </Label>
                                    <Input
                                        id={`key-name-${key.id}`}
                                        name="name"
                                        value={key.name}
                                        required
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                <div class="space-y-1.5">
                                    <Label for={`key-text-${key.id}`} class="text-xs">
                                        Text Quota Limit
                                    </Label>
                                    <Input
                                        id={`key-text-${key.id}`}
                                        name="text_quota_limit"
                                        type="number"
                                        min="0"
                                        value={key.text_quota_limit ?? ''}
                                        placeholder="Unlimited"
                                    />
                                    <InputError message={errors.text_quota_limit} />
                                </div>

                                <div class="space-y-1.5">
                                    <Label for={`key-media-${key.id}`} class="text-xs">
                                        Media Quota Limit
                                    </Label>
                                    <Input
                                        id={`key-media-${key.id}`}
                                        name="media_quota_limit"
                                        type="number"
                                        min="0"
                                        value={key.media_quota_limit ?? ''}
                                        placeholder="Unlimited"
                                    />
                                    <InputError message={errors.media_quota_limit} />
                                </div>

                                <div class="space-y-1.5">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                                        <div class="min-w-0 flex-1 space-y-1.5">
                                            <Label for={`key-status-${key.id}`} class="text-xs">
                                                Status
                                            </Label>
                                            <TonalSelect
                                                id={`key-status-${key.id}`}
                                                name="is_active"
                                                value={keyStatusDrafts[key.id] ?? (key.is_active ? '1' : '0')}
                                                onchange={(nextValue) => {
                                                    keyStatusDrafts[key.id] = nextValue;
                                                }}
                                                options={statusOptions}
                                            />
                                        </div>
                                        <Button type="submit" size="default" disabled={processing}>
                                            <Save class="size-3.5" />
                                            <span>Save</span>
                                        </Button>
                                    </div>
                                    <InputError message={errors.is_active} />
                                </div>
                            {/snippet}
                        </Form>
                    </SurfaceCard>
                {/each}
            </div>
        {/if}
    </SurfaceCard>
</div>
