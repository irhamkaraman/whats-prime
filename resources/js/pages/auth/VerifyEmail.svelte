<script module lang="ts">
    export const layout = {
        title: 'Email verification',
        description:
            'Please verify your email address by clicking on the link we just emailed to you.',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { logout } from '@/routes';
    import { send } from '@/routes/verification';

    let {
        status = '',
    }: {
        status?: string;
    } = $props();
</script>

<AppHead title="Email verification" />

{#if status === 'verification-link-sent'}
    <div
        class="mb-6 rounded-2xl bg-emerald-500/15 px-4 py-3 text-center text-sm font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300"
    >
        A new verification link has been sent to the email address you provided
        during registration.
    </div>
{/if}

<Form {...send.form()} class="space-y-6 text-center">
    {#snippet children({ processing })}
        <Button
            type="submit"
            disabled={processing}
            variant="secondary"
            class="h-11 w-full cursor-pointer rounded-2xl font-semibold"
        >
            {#if processing}<Spinner />{/if}
            Resend verification email
        </Button>

        <TextLink href={logout()} as="button" class="mx-auto block text-sm">
            Log out
        </TextLink>
    {/snippet}
</Form>
