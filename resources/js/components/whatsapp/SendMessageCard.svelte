<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import ImageIcon from '@lucide/svelte/icons/image';
    import MessageSquareText from '@lucide/svelte/icons/message-square-text';
    import Send from '@lucide/svelte/icons/send';
    import {
        sendMedia,
        sendText,
    } from '@/actions/App/Http/Controllers/MessageController';
    import StatusPill from '@/components/design/StatusPill.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import TonalSelect, {
        type SelectOption,
    } from '@/components/design/TonalSelect.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import type { ApiKeyItem, SharedGatewayInfo } from '@/types';

    let {
        sharedDevices = [],
        apiKeys = [],
    }: {
        sharedDevices?: SharedGatewayInfo[];
        apiKeys?: ApiKeyItem[];
    } = $props();

    let mode = $state<'text' | 'media'>('text');
    let selectedApiKeyId = $state('');
    let mediaType = $state<'image' | 'document'>('image');

    const gatewayReady = $derived(
        sharedDevices.some((device) => device.status === 'working'),
    );
    const activeApiKeys = $derived(apiKeys.filter((item) => item.is_active));

    $effect(() => {
        if (
            selectedApiKeyId !== '' &&
            !activeApiKeys.some((key) => key.id === selectedApiKeyId)
        ) {
            selectedApiKeyId = '';
        }
    });

    const apiKeyOptions: SelectOption[] = $derived([
        { value: '', label: 'Account Quota Direct' },
        ...activeApiKeys.map((key) => ({
            value: key.id,
            label: `${key.name} (${key.token_prefix}...)`,
        })),
    ]);

    const mediaTypeOptions: SelectOption[] = [
        { value: 'image', label: 'Image' },
        { value: 'document', label: 'Document' },
    ];
</script>

<SurfaceCard tone="raised" padding="lg" class="min-w-0 space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="space-y-1.5">
            <h2 class="text-xl font-semibold tracking-tight text-foreground sm:text-2xl">
                Quick Send Message
            </h2>
            <p class="text-sm leading-relaxed text-muted-foreground">
                Send a test message directly from your workspace (consumes 1 text or 1 media quota).
            </p>
        </div>

        <StatusPill
            label={gatewayReady ? 'Gateway Active' : 'Gateway Unavailable'}
            variant={gatewayReady ? 'success' : 'warning'}
            pulse={gatewayReady}
        />
    </div>

    <div
        class="inline-flex flex-wrap items-center gap-1.5 rounded-2xl bg-[var(--surface-subtle)] p-1.5"
        role="tablist"
        aria-label="Message type"
    >
        <button
            type="button"
            role="tab"
            aria-selected={mode === 'text'}
            onclick={() => (mode = 'text')}
            class={mode === 'text'
                ? 'inline-flex cursor-pointer items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors'
                : 'inline-flex cursor-pointer items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground'}
        >
            <MessageSquareText class="size-4" />
            <span>Text Message</span>
        </button>

        <button
            type="button"
            role="tab"
            aria-selected={mode === 'media'}
            onclick={() => (mode = 'media')}
            class={mode === 'media'
                ? 'inline-flex cursor-pointer items-center gap-2 rounded-xl bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors'
                : 'inline-flex cursor-pointer items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground'}
        >
            <ImageIcon class="size-4" />
            <span>Image / Document</span>
        </button>
    </div>

    {#if !gatewayReady}
        <SurfaceCard tone="subtle" padding="md">
            <p class="text-sm leading-relaxed text-muted-foreground">
                The shared WhatsApp gateway is not active right now. Please contact your workspace administrator to enable message delivery.
            </p>
        </SurfaceCard>
    {:else if mode === 'text'}
        <Form
            {...sendText.form()}
            resetOnSuccess={['to', 'text', 'reply_to']}
            options={{ preserveScroll: true }}
            class="space-y-5"
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <Label for="text-to">Recipient Number</Label>
                        <Input
                            id="text-to"
                            name="to"
                            placeholder="6281234567890"
                            required
                        />
                        <InputError message={errors.to} />
                    </div>

                    <div class="space-y-2">
                        <Label for="text-apikey">Track Under API Key (Optional)</Label>
                        <TonalSelect
                            id="text-apikey"
                            name="api_key_id"
                            bind:value={selectedApiKeyId}
                            options={apiKeyOptions}
                        />
                        <InputError message={errors.api_key_id} />
                    </div>
                </div>

                <div class="space-y-2">
                    <Label for="text-body">Message Body</Label>
                    <textarea
                        id="text-body"
                        name="text"
                        rows="3"
                        required
                        placeholder="Hello from WhatsPrime..."
                        class="flex w-full rounded-xl bg-[var(--surface-subtle)] px-3.5 py-2.5 text-sm text-foreground transition-colors placeholder:text-muted-foreground focus-visible:bg-[var(--surface-raised)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                    ></textarea>
                    <InputError message={errors.text} />
                </div>

                <div class="space-y-2">
                    <Label for="text-reply-to">Reply To Message ID (Optional)</Label>
                    <Input
                        id="text-reply-to"
                        name="reply_to"
                        placeholder="Optional message ID to quote in reply"
                    />
                    <InputError message={errors.reply_to} />
                </div>

                <div class="pt-1">
                    <Button type="submit" size="lg" disabled={processing}>
                        <Send class="size-4" />
                        <span>{processing ? 'Sending...' : 'Send Text'}</span>
                    </Button>
                </div>
            {/snippet}
        </Form>
    {:else}
        <Form
            {...sendMedia.form()}
            resetOnSuccess={['to', 'media_url', 'file', 'caption', 'filename', 'reply_to']}
            options={{ preserveScroll: true }}
            class="space-y-5"
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-5 md:grid-cols-3">
                    <div class="space-y-2">
                        <Label for="media-type">Media Type</Label>
                        <TonalSelect
                            id="media-type"
                            name="type"
                            bind:value={mediaType}
                            options={mediaTypeOptions}
                        />
                        <InputError message={errors.type} />
                    </div>

                    <div class="space-y-2">
                        <Label for="media-to">Recipient Number</Label>
                        <Input
                            id="media-to"
                            name="to"
                            placeholder="6281234567890"
                            required
                        />
                        <InputError message={errors.to} />
                    </div>

                    <div class="space-y-2">
                        <Label for="media-apikey">Track Under API Key (Optional)</Label>
                        <TonalSelect
                            id="media-apikey"
                            name="api_key_id"
                            bind:value={selectedApiKeyId}
                            options={apiKeyOptions}
                        />
                        <InputError message={errors.api_key_id} />
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <Label for="media-url">Media URL (Public HTTP/HTTPS)</Label>
                        <Input
                            id="media-url"
                            name="media_url"
                            type="url"
                            placeholder="https://example.com/invoice.pdf"
                        />
                        <InputError message={errors.media_url} />
                    </div>

                    <div class="space-y-2">
                        <Label for="media-file">Or Upload File (Max 10 MB)</Label>
                        <Input id="media-file" name="file" type="file" />
                        <InputError message={errors.file} />
                    </div>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    <div class="space-y-2">
                        <Label for="media-caption">Caption (Optional)</Label>
                        <Input
                            id="media-caption"
                            name="caption"
                            placeholder="Optional caption..."
                        />
                        <InputError message={errors.caption} />
                    </div>

                    <div class="space-y-2">
                        <Label for="media-filename">Filename (Optional)</Label>
                        <Input
                            id="media-filename"
                            name="filename"
                            placeholder="invoice.pdf"
                        />
                        <InputError message={errors.filename} />
                    </div>

                    <div class="space-y-2">
                        <Label for="media-reply-to">Reply To Message ID (Optional)</Label>
                        <Input
                            id="media-reply-to"
                            name="reply_to"
                            placeholder="Optional message ID"
                        />
                        <InputError message={errors.reply_to} />
                    </div>
                </div>

                <div class="pt-1">
                    <Button type="submit" size="lg" disabled={processing}>
                        <Send class="size-4" />
                        <span>{processing ? 'Sending...' : 'Send Media'}</span>
                    </Button>
                </div>
            {/snippet}
        </Form>
    {/if}
</SurfaceCard>
