<script lang="ts">
    import Copy from '@lucide/svelte/icons/copy';
    import { toast } from 'svelte-sonner';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';

    const origin =
        typeof window !== 'undefined' ? window.location.origin : 'http://localhost:8000';

    const textSnippet = $derived(
        `curl -X POST ${origin}/api/v1/messages/text \\\n  -H "X-Api-Key: YOUR_API_KEY" \\\n  -H "Content-Type: application/json" \\\n  -d '{"to":"6281234567890","text":"Hello from WhatsPrime API"}'`,
    );

    const mediaSnippet = $derived(
        `curl -X POST ${origin}/api/v1/messages/media \\\n  -H "X-Api-Key: YOUR_API_KEY" \\\n  -H "Content-Type: application/json" \\\n  -d '{"to":"6281234567890","type":"image","media_url":"https://example.com/photo.jpg","caption":"Order confirmed"}'`,
    );

    async function copySnippet(code: string): Promise<void> {
        await navigator.clipboard.writeText(code);
        toast.success('cURL snippet copied.');
    }
</script>

<Card>
    <CardHeader>
        <CardTitle>REST API Integration (/api/v1)</CardTitle>
        <CardDescription>
            Authenticate with your account API Key. Backend enforces per-key and account quotas in PostgreSQL and forwards to Admin's active WAHA session.
        </CardDescription>
    </CardHeader>
    <CardContent class="grid gap-4 lg:grid-cols-2">
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase text-muted-foreground">
                    Send Text (1 Text Quota)
                </span>
                <Button size="sm" variant="ghost" onclick={() => copySnippet(textSnippet)}>
                    <Copy class="mr-1 size-3.5" />
                    Copy
                </Button>
            </div>
            <pre class="overflow-x-auto rounded-lg bg-muted p-3 text-xs">{textSnippet}</pre>
        </div>

        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium uppercase text-muted-foreground">
                    Send Image / Document (1 Media Quota)
                </span>
                <Button size="sm" variant="ghost" onclick={() => copySnippet(mediaSnippet)}>
                    <Copy class="mr-1 size-3.5" />
                    Copy
                </Button>
            </div>
            <pre class="overflow-x-auto rounded-lg bg-muted p-3 text-xs">{mediaSnippet}</pre>
        </div>
    </CardContent>
</Card>
