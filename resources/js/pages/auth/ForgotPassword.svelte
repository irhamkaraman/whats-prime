<script module lang="ts">
    export const layout = {
        title: 'Forgot password',
        description: 'Enter your email to receive a password reset link',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { login } from '@/routes';
    import { email } from '@/routes/password';

    let {
        status = '',
    }: {
        status?: string;
    } = $props();
</script>

<AppHead title="Forgot password" />

{#if status}
    <div
        class="mb-6 rounded-2xl bg-emerald-500/15 px-4 py-3 text-center text-sm font-medium text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300"
    >
        {status}
    </div>
{/if}

<div class="space-y-6">
    <Form {...email.form()} class="space-y-6">
        {#snippet children({ errors, processing })}
            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    autocomplete="off"
                    placeholder="email@example.com"
                    class="h-11 rounded-2xl"
                />
                <InputError message={errors.email} />
            </div>

            <Button
                type="submit"
                class="h-11 w-full cursor-pointer rounded-2xl font-semibold"
                disabled={processing}
                data-test="email-password-reset-link-button"
            >
                {#if processing}<Spinner />{/if}
                Email password reset link
            </Button>
        {/snippet}
    </Form>

    <div class="space-x-1 text-center text-sm text-muted-foreground">
        <span>Or, return to</span>
        <TextLink href={login()}>log in</TextLink>
    </div>
</div>
