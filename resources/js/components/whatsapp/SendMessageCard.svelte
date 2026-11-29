<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Send from '@lucide/svelte/icons/send';
    import {
        sendMedia,
        sendText,
    } from '@/actions/App/Http/Controllers/MessageController';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import type { ApiKeyItem, Device } from '@/types';

    let {
        sharedDevices = [],
        apiKeys = [],
    }: {
        sharedDevices?: Device[];
        apiKeys?: ApiKeyItem[];
    } = $props();

    let mode = $state<'text' | 'media'>('text');
    let selectedApiKeyId = $state('');
    let mediaType = $state<'image' | 'document'>('image');

    const activeGateway = $derived(sharedDevices[0] ?? null);
    const activeApiKeys = $derived(apiKeys.filter((item) => item.is_active));
</script>

<Card>
    <CardHeader>
        <CardTitle>Quick Send Message</CardTitle>
        <CardDescription>
            Send a test message directly from dashboard (consumes 1 text or 1 media quota)
        </CardDescription>
    </CardHeader>
    <CardContent class="space-y-4">
        <div class="flex gap-2">
            <Button
                type="button"
                size="sm"
                variant={mode === 'text' ? 'default' : 'outline'}
                onclick={() => (mode = 'text')}
            >
                Text Message
            </Button>
            <Button
                type="button"
                size="sm"
                variant={mode === 'media' ? 'default' : 'outline'}
                onclick={() => (mode = 'media')}
            >
                Image / Document
            </Button>
        </div>

        {#if !activeGateway}
            <p class="text-sm text-muted-foreground">
                No active Admin WAHA session is available yet. Ask Admin to activate a session on the Admin Panel.
            </p>
        {:else if mode === 'text'}
            <Form {...sendText.form()} resetOnSuccess class="space-y-4">
                {#snippet children({ errors, processing })}
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="text-to">Recipient Number</Label>
                            <Input
                                id="text-to"
                                name="to"
                                placeholder="6281234567890"
                                required
                            />
                            <InputError message={errors.to} />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="text-apikey">Track Under API Key (Optional)</Label>
                            <select
                                id="text-apikey"
                                name="api_key_id"
                                bind:value={selectedApiKeyId}
                                class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs"
                            >
                                <option value="">Account Quota Direct</option>
                                {#each activeApiKeys as key (key.id)}
                                    <option value={key.id}>
                                        {key.name} ({key.token_prefix}...)
                                    </option>
                                {/each}
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="text-body">Message Body</Label>
                        <textarea
                            id="text-body"
                            name="text"
                            rows="3"
                            required
                            placeholder="Hello from WhatsPrime..."
                            class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                        ></textarea>
                        <InputError message={errors.text} />
                    </div>

                    <Button type="submit" disabled={processing}>
                        <Send class="mr-1.5 size-4" />
                        Send Text
                    </Button>
                {/snippet}
            </Form>
        {:else}
            <Form {...sendMedia.form()} resetOnSuccess class="space-y-4">
                {#snippet children({ errors, processing })}
                    <div class="grid gap-4 md:grid-cols-3">
                        <div class="space-y-1.5">
                            <Label for="media-type">Media Type</Label>
                            <select
                                id="media-type"
                                name="type"
                                bind:value={mediaType}
                                class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs"
                            >
                                <option value="image">Image</option>
                                <option value="document">Document</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <Label for="media-to">Recipient Number</Label>
                            <Input
                                id="media-to"
                                name="to"
                                placeholder="6281234567890"
                                required
                            />
                            <InputError message={errors.to} />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="media-apikey">Track Under API Key (Optional)</Label>
                            <select
                                id="media-apikey"
                                name="api_key_id"
                                bind:value={selectedApiKeyId}
                                class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs"
                            >
                                <option value="">Account Quota Direct</option>
                                {#each activeApiKeys as key (key.id)}
                                    <option value={key.id}>
                                        {key.name} ({key.token_prefix}...)
                                    </option>
                                {/each}
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-1.5">
                            <Label for="media-url">Media URL (Public HTTP/HTTPS)</Label>
                            <Input
                                id="media-url"
                                name="media_url"
                                type="url"
                                placeholder="https://example.com/invoice.pdf"
                            />
                            <InputError message={errors.media_url} />
                        </div>

                        <div class="space-y-1.5">
                            <Label for="media-file">Or Upload File (max 10 MB)</Label>
                            <Input id="media-file" name="file" type="file" />
                            <InputError message={errors.file} />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="media-caption">Caption (Optional)</Label>
                        <Input id="media-caption" name="caption" placeholder="Caption..." />
                        <InputError message={errors.caption} />
                    </div>

                    <Button type="submit" disabled={processing}>
                        <Send class="mr-1.5 size-4" />
                        Send Media
                    </Button>
                {/snippet}
            </Form>
        {/if}
    </CardContent>
</Card>
