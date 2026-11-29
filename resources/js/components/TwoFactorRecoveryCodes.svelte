<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import EyeOff from '@lucide/svelte/icons/eye-off';
    import LockKeyhole from '@lucide/svelte/icons/lock-keyhole';
    import RefreshCw from '@lucide/svelte/icons/refresh-cw';
    import { onMount, tick } from 'svelte';
    import AlertError from '@/components/AlertError.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import { Button } from '@/components/ui/button';
    import { twoFactorAuthState } from '@/lib/twoFactorAuth.svelte';
    import { regenerateRecoveryCodes } from '@/routes/two-factor';

    const twoFactorAuth = twoFactorAuthState();
    let isRecoveryCodesVisible = $state(false);
    let recoveryCodeSectionRef = $state<HTMLDivElement | undefined>();

    async function toggleRecoveryCodesVisibility(): Promise<void> {
        if (
            !isRecoveryCodesVisible &&
            !twoFactorAuth.state.recoveryCodesList.length
        ) {
            await twoFactorAuth.fetchRecoveryCodes();
        }

        isRecoveryCodesVisible = !isRecoveryCodesVisible;

        if (isRecoveryCodesVisible) {
            await tick();
            recoveryCodeSectionRef?.scrollIntoView({ behavior: 'smooth' });
        }
    }

    onMount(async () => {
        if (!twoFactorAuth.state.recoveryCodesList.length) {
            await twoFactorAuth.fetchRecoveryCodes();
        }
    });
</script>

<SurfaceCard tone="subtle" padding="md" class="w-full space-y-5">
    <div class="space-y-1.5">
        <div
            class="flex items-center gap-2.5 text-base font-semibold tracking-tight text-foreground"
        >
            <LockKeyhole class="size-4 text-[#E43D12]" />
            <span>2FA recovery codes</span>
        </div>
        <p class="text-sm leading-relaxed text-muted-foreground">
            Recovery codes let you regain access if you lose your 2FA device.
            Store them in a secure password manager.
        </p>
    </div>

    <div
        class="flex flex-col gap-3 select-none sm:flex-row sm:items-center sm:justify-between"
    >
        <Button
            onclick={toggleRecoveryCodesVisibility}
            class="h-10 w-fit cursor-pointer rounded-xl px-4 font-semibold"
        >
            {#if isRecoveryCodesVisible}
                <EyeOff class="size-4" />
            {:else}
                <Eye class="size-4" />
            {/if}
            {isRecoveryCodesVisible ? 'Hide' : 'View'} recovery codes
        </Button>

        {#if isRecoveryCodesVisible && twoFactorAuth.state.recoveryCodesList.length}
            <Form
                {...regenerateRecoveryCodes.form()}
                options={{ preserveScroll: true }}
                onSuccess={() => twoFactorAuth.fetchRecoveryCodes()}
            >
                {#snippet children({ processing })}
                    <Button
                        variant="secondary"
                        type="submit"
                        class="h-10 cursor-pointer rounded-xl px-4"
                        disabled={processing}
                    >
                        <RefreshCw class="size-4" /> Regenerate codes
                    </Button>
                {/snippet}
            </Form>
        {/if}
    </div>

    <div
        class="relative overflow-hidden transition-all duration-300 {isRecoveryCodesVisible
            ? 'h-auto opacity-100'
            : 'h-0 opacity-0'}"
    >
        {#if twoFactorAuth.state.errors.length}
            <div class="mt-4">
                <AlertError errors={twoFactorAuth.state.errors} />
            </div>
        {:else}
            <div class="mt-2 space-y-3">
                <div
                    bind:this={recoveryCodeSectionRef}
                    class="grid gap-1.5 rounded-2xl bg-[var(--surface-raised)] p-5 font-mono text-sm text-foreground sm:grid-cols-2"
                >
                    {#if !twoFactorAuth.state.recoveryCodesList.length}
                        <div class="space-y-2 sm:col-span-2">
                            {#each { length: 8 } as _, n (n)}
                                <div
                                    class="h-4 animate-pulse rounded-lg bg-[var(--surface-elevated)]"
                                ></div>
                            {/each}
                        </div>
                    {:else}
                        {#each twoFactorAuth.state.recoveryCodesList as code, index (index)}
                            <div>{code}</div>
                        {/each}
                    {/if}
                </div>
                <p class="text-xs leading-relaxed text-muted-foreground select-none">
                    Each recovery code can be used once to access your account
                    and will be removed after use. If you need more, click
                    <span class="font-semibold text-foreground"
                        >Regenerate codes</span
                    >
                    above.
                </p>
            </div>
        {/if}
    </div>
</SurfaceCard>
