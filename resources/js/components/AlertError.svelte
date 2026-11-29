<script lang="ts">
    import CircleAlert from '@lucide/svelte/icons/circle-alert';
    import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';

    let {
        errors = [],
        title = 'Something went wrong.',
    }: {
        errors: string[];
        title?: string;
    } = $props();

    const uniqueErrors = $derived([...new Set(errors)]);
</script>

<Alert variant="destructive" class="rounded-2xl border-0 shadow-none">
    <CircleAlert class="size-4" />
    <AlertTitle class="font-semibold">{title}</AlertTitle>
    <AlertDescription>
        <ul class="mt-1 list-inside list-disc space-y-1 text-sm leading-relaxed">
            {#each uniqueErrors as error (error)}
                <li>{error}</li>
            {/each}
        </ul>
    </AlertDescription>
</Alert>
