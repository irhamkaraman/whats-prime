<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Copy from '@lucide/svelte/icons/copy';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import Plus from '@lucide/svelte/icons/plus';
    import RefreshCw from '@lucide/svelte/icons/refresh-cw';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import { toast } from 'svelte-sonner';
    import {
        destroy as destroyApiKey,
        rotate as rotateApiKey,
        store as storeApiKey,
        update as updateApiKey,
    } from '@/actions/App/Http/Controllers/ApiKeyController';
    import InputError from '@/components/InputError.svelte';
    import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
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
    import { Label } from '@/components/ui/label';
    import { formatShortDate } from '@/lib/whatsappFormatters';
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

    async function copyToken(token: string): Promise<void> {
        await navigator.clipboard.writeText(token);
        toast.success('API Key copied to clipboard.');
    }
</script>

<div class="space-y-6">
    <Card>
        <CardHeader>
            <CardTitle>Create API Key</CardTitle>
            <CardDescription>
                Account balance: {quotaSummary.text_remaining} text · {quotaSummary.media_remaining} media. Set optional per-key quota limits below.
            </CardDescription>
        </CardHeader>
        <CardContent>
            <Form {...storeApiKey.form()} resetOnSuccess class="grid gap-4 md:grid-cols-4 md:items-end">
                {#snippet children({ errors, processing })}
                    <div class="space-y-1.5 md:col-span-2">
                        <Label for="key-name">Key Name</Label>
                        <Input
                            id="key-name"
                            name="name"
                            placeholder="Production App / Bot Notifikasi"
                            required
                        />
                        <InputError message={errors.name} />
                    </div>

                    <div class="space-y-1.5">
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

                    <div class="space-y-1.5">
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

                    <div class="md:col-span-4">
                        <Button type="submit" disabled={processing}>
                            <Plus class="mr-1.5 size-4" />
                            Generate API Key
                        </Button>
                    </div>
                {/snippet}
            </Form>
        </CardContent>
    </Card>

    {#if revealedApiKey}
        <Alert>
            <KeyRound class="size-4" />
            <AlertTitle>Save API Key "{revealedApiKey.name}" Now</AlertTitle>
            <AlertDescription class="mt-2 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <code class="break-all rounded bg-muted px-2 py-1 text-xs">
                    {revealedApiKey.token}
                </code>
                <Button
                    type="button"
                    size="sm"
                    variant="outline"
                    onclick={() => copyToken(revealedApiKey.token)}
                >
                    <Copy class="mr-1 size-3.5" />
                    Copy
                </Button>
            </AlertDescription>
        </Alert>
    {/if}

    <Card>
        <CardHeader>
            <CardTitle>Your API Keys & Quota Controls</CardTitle>
            <CardDescription>
                Requests using an API Key deduct your account quota and count toward the key's configured limit.
            </CardDescription>
        </CardHeader>
        <CardContent>
            {#if apiKeys.length === 0}
                <div class="rounded-lg border border-dashed p-8 text-center text-sm text-muted-foreground">
                    No API Keys created yet. Generate one above to integrate with `/api/v1`.
                </div>
            {:else}
                <div class="space-y-4">
                    {#each apiKeys as key (key.id)}
                        <div class="space-y-4 rounded-lg border p-4">
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-medium">{key.name}</span>
                                        <Badge variant={key.is_active ? 'default' : 'secondary'}>
                                            {key.is_active ? 'Active' : 'Paused'}
                                        </Badge>
                                    </div>
                                    <div class="mt-1 text-xs text-muted-foreground">
                                        Prefix: <code>{key.token_prefix}...</code>
                                        · Text used: {key.text_quota_used} / {key.text_quota_limit ?? '∞'}
                                        · Media used: {key.media_quota_used} / {key.media_quota_limit ?? '∞'}
                                        · Last used: {formatShortDate(key.last_used_at)}
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Form {...rotateApiKey.form(key.id)}>
                                        {#snippet children({ processing })}
                                            <Button type="submit" size="sm" variant="outline" disabled={processing}>
                                                <RefreshCw class="mr-1 size-3.5" />
                                                Rotate
                                            </Button>
                                        {/snippet}
                                    </Form>

                                    <Form {...destroyApiKey.form(key.id)}>
                                        {#snippet children({ processing })}
                                            <Button type="submit" size="sm" variant="destructive" disabled={processing}>
                                                <Trash2 class="size-3.5" />
                                            </Button>
                                        {/snippet}
                                    </Form>
                                </div>
                            </div>

                            <Form
                                {...updateApiKey.form(key.id)}
                                class="grid gap-3 border-t pt-3 sm:grid-cols-4 sm:items-end"
                            >
                                {#snippet children({ processing })}
                                    <div class="space-y-1">
                                        <Label class="text-xs">Name</Label>
                                        <Input name="name" value={key.name} class="h-8 text-xs" required />
                                    </div>
                                    <div class="space-y-1">
                                        <Label class="text-xs">Text Quota Limit</Label>
                                        <Input
                                            name="text_quota_limit"
                                            type="number"
                                            min="0"
                                            value={key.text_quota_limit ?? ''}
                                            placeholder="Unlimited"
                                            class="h-8 text-xs"
                                        />
                                    </div>
                                    <div class="space-y-1">
                                        <Label class="text-xs">Media Quota Limit</Label>
                                        <Input
                                            name="media_quota_limit"
                                            type="number"
                                            min="0"
                                            value={key.media_quota_limit ?? ''}
                                            placeholder="Unlimited"
                                            class="h-8 text-xs"
                                        />
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <select
                                            name="is_active"
                                            value={key.is_active ? '1' : '0'}
                                            class="h-8 rounded-md border border-input bg-transparent px-2 text-xs"
                                        >
                                            <option value="1">Active</option>
                                            <option value="0">Paused</option>
                                        </select>
                                        <Button type="submit" size="sm" disabled={processing}>
                                            Save
                                        </Button>
                                    </div>
                                {/snippet}
                            </Form>
                        </div>
                    {/each}
                </div>
            {/if}
        </CardContent>
    </Card>
</div>
