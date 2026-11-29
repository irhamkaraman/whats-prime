<script lang="ts">
    import type { UrlMethodPair } from '@inertiajs/core';
    import { router } from '@inertiajs/svelte';
    import { usePasskeyVerify } from '@laravel/passkeys/svelte';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import { untrack } from 'svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';

    type Props = {
        routes?: {
            options: UrlMethodPair;
            submit: UrlMethodPair;
        };
        label?: string;
        loadingLabel?: string;
        separator?: string;
    };

    let props: Props = $props();
    const initialRoutes = untrack(() => props.routes);

    const passkeyVerify = usePasskeyVerify({
        ...(initialRoutes
            ? {
                  routes: {
                      options: initialRoutes.options.url,
                      submit: initialRoutes.submit.url,
                  },
              }
            : {}),
        onSuccess: (response) => {
            const redirect = response.redirect;
            router.visit(redirect ?? '/dashboard');
        },
    });
</script>

{#if passkeyVerify.isSupported}
    <div class="grid gap-3">
        <Button
            type="button"
            variant="secondary"
            class="h-11 w-full cursor-pointer rounded-2xl font-medium"
            onclick={passkeyVerify.verify}
            disabled={passkeyVerify.isLoading}
        >
            {#if passkeyVerify.isLoading}
                <Spinner />
            {:else}
                <KeyRound class="size-4 text-[#E43D12]" />
            {/if}
            <span>
                {passkeyVerify.isLoading
                    ? (props.loadingLabel ?? 'Authenticating...')
                    : (props.label ?? 'Sign in with a passkey')}
            </span>
        </Button>

        {#if passkeyVerify.error}
            <div class="text-center">
                <InputError message={passkeyVerify.error} />
            </div>
        {/if}
    </div>

    <div class="my-6 flex items-center justify-center">
        <span
            class="rounded-full bg-[var(--surface-subtle)] px-3.5 py-1 text-[11px] font-semibold tracking-[0.12em] text-muted-foreground uppercase"
        >
            {props.separator ?? 'Or continue with email'}
        </span>
    </div>
{/if}
