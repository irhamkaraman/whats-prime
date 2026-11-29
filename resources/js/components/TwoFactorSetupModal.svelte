<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Check from '@lucide/svelte/icons/check';
    import Copy from '@lucide/svelte/icons/copy';
    import ScanLine from '@lucide/svelte/icons/scan-line';
    import { onDestroy, tick } from 'svelte';
    import AlertError from '@/components/AlertError.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogContent,
        DialogDescription,
        DialogTitle,
    } from '@/components/ui/dialog';
    import {
        InputOTP,
        InputOTPGroup,
        InputOTPSlot,
    } from '@/components/ui/input-otp';
    import { Spinner } from '@/components/ui/spinner';
    import { useClipboard } from '@/composables/useClipboard.svelte';
    import { twoFactorAuthState } from '@/lib/twoFactorAuth.svelte';
    import { confirm } from '@/routes/two-factor';
    import type { TwoFactorConfigContent } from '@/types';

    let {
        requiresConfirmation,
        twoFactorEnabled,
        isOpen = $bindable(false),
    }: {
        requiresConfirmation: boolean;
        twoFactorEnabled: boolean;
        isOpen?: boolean;
    } = $props();

    const clipboard = useClipboard();
    const twoFactorAuth = twoFactorAuthState();

    let showVerificationStep = $state(false);
    let code = $state('');
    let pinInputContainerRef = $state<HTMLDivElement>();

    const modalConfig: TwoFactorConfigContent = $derived.by(() => {
        if (twoFactorEnabled) {
            return {
                title: 'Two-factor authentication enabled',
                description:
                    'Two-factor authentication is now enabled. Scan the QR code or enter the setup key in your authenticator app.',
                buttonText: 'Close',
            };
        }

        if (showVerificationStep) {
            return {
                title: 'Verify authentication code',
                description:
                    'Enter the 6-digit code from your authenticator app',
                buttonText: 'Continue',
            };
        }

        return {
            title: 'Enable two-factor authentication',
            description:
                'To finish enabling two-factor authentication, scan the QR code or enter the setup key in your authenticator app',
            buttonText: 'Continue',
        };
    });

    const qrCodeDataUrl = $derived.by(() => {
        const qrCodeSvg = twoFactorAuth.state.qrCodeSvg;

        if (!qrCodeSvg) {
            return '';
        }

        return `data:image/svg+xml;utf8,${encodeURIComponent(qrCodeSvg)}`;
    });

    async function handleModalNextStep(): Promise<void> {
        if (requiresConfirmation) {
            showVerificationStep = true;
            await tick();
            pinInputContainerRef?.querySelector('input')?.focus();

            return;
        }

        twoFactorAuth.clearSetupData();
        isOpen = false;
    }

    function resetModalState(): void {
        if (twoFactorEnabled) {
            twoFactorAuth.clearSetupData();
        }

        showVerificationStep = false;
        code = '';
    }

    $effect(() => {
        if (!isOpen) {
            resetModalState();

            return;
        }

        if (!twoFactorAuth.state.qrCodeSvg) {
            twoFactorAuth.fetchSetupData();
        }
    });

    onDestroy(() => {
        clipboard.destroy();
    });
</script>

<Dialog bind:open={isOpen}>
    <DialogContent class="space-y-6 sm:max-w-md">
        <div class="flex flex-col items-center justify-center text-center">
            <div
                class="mb-4 flex size-14 items-center justify-center rounded-2xl bg-[var(--surface-subtle)] text-[#E43D12]"
            >
                <ScanLine class="size-7" />
            </div>
            <div class="space-y-2">
                <DialogTitle>{modalConfig.title}</DialogTitle>
                <DialogDescription>
                    {modalConfig.description}
                </DialogDescription>
            </div>
        </div>

        <div
            class="relative flex w-auto flex-col items-center justify-center space-y-5"
        >
            {#if !showVerificationStep}
                {#if twoFactorAuth.state.errors.length}
                    <AlertError errors={twoFactorAuth.state.errors} />
                {:else}
                    <div
                        class="relative mx-auto flex max-w-md items-center overflow-hidden"
                    >
                        <div
                            class="relative mx-auto aspect-square w-60 overflow-hidden rounded-3xl bg-[#FAF9F5] p-5"
                        >
                            {#if !twoFactorAuth.state.qrCodeSvg}
                                <div
                                    class="absolute inset-0 z-10 flex aspect-square h-auto w-full animate-pulse items-center justify-center bg-[var(--surface-subtle)]"
                                >
                                    <Spinner class="size-6" />
                                </div>
                            {:else}
                                <div
                                    class="flex aspect-square size-full items-center justify-center [&>svg]:size-full"
                                >
                                    <img
                                        src={qrCodeDataUrl}
                                        alt="Two-factor authentication QR code"
                                        class="size-full"
                                    />
                                </div>
                            {/if}
                        </div>
                    </div>

                    <Button
                        class="h-11 w-full cursor-pointer rounded-2xl font-semibold"
                        onclick={handleModalNextStep}
                    >
                        {modalConfig.buttonText}
                    </Button>

                    <div class="flex w-full items-center justify-center">
                        <span
                            class="rounded-full bg-[var(--surface-subtle)] px-3.5 py-1 text-xs font-medium text-muted-foreground"
                        >
                            or enter the code manually
                        </span>
                    </div>

                    <div class="w-full">
                        <div
                            class="flex w-full items-stretch overflow-hidden rounded-2xl bg-[var(--surface-subtle)]"
                        >
                            {#if !twoFactorAuth.state.manualSetupKey}
                                <div
                                    class="flex h-11 w-full items-center justify-center p-3"
                                >
                                    <Spinner />
                                </div>
                            {:else}
                                <input
                                    type="text"
                                    readonly
                                    value={twoFactorAuth.state.manualSetupKey}
                                    class="h-11 w-full bg-transparent px-4 font-mono text-sm text-foreground focus-visible:outline-none"
                                />
                                <button
                                    type="button"
                                    onclick={() =>
                                        clipboard.copy(
                                            twoFactorAuth.state
                                                .manualSetupKey || '',
                                        )}
                                    aria-label="Copy setup key"
                                    class="flex min-w-11 cursor-pointer items-center justify-center bg-[var(--surface-elevated)] px-3 text-foreground transition-colors hover:bg-[var(--surface-elevated)]/80"
                                >
                                    {#if clipboard.copied}
                                        <Check class="size-4 text-[#EFB11D]" />
                                    {:else}
                                        <Copy class="size-4" />
                                    {/if}
                                </button>
                            {/if}
                        </div>
                    </div>
                {/if}
            {:else}
                <Form
                    {...confirm.form()}
                    class="w-full"
                    resetOnError
                    onFinish={() => (code = '')}
                    onSuccess={() => (isOpen = false)}
                >
                    {#snippet children({ errors: formErrors, processing })}
                        <input type="hidden" name="code" value={code} />
                        <div
                            bind:this={pinInputContainerRef}
                            class="relative w-full space-y-5"
                        >
                            <div
                                class="flex w-full flex-col items-center justify-center space-y-3 py-2"
                            >
                                <InputOTP
                                    id="otp"
                                    bind:value={code}
                                    maxlength={6}
                                    disabled={processing}
                                    autofocus
                                >
                                    <InputOTPGroup class="gap-1.5 sm:gap-2">
                                        {#each { length: 6 } as _, i (i)}
                                            <InputOTPSlot index={i} />
                                        {/each}
                                    </InputOTPGroup>
                                </InputOTP>
                                <InputError
                                    message={formErrors?.[
                                        'confirmTwoFactorAuthentication.code'
                                    ]}
                                />
                            </div>

                            <div class="flex w-full items-center gap-3">
                                <Button
                                    type="button"
                                    variant="secondary"
                                    class="h-11 w-auto flex-1 cursor-pointer rounded-2xl"
                                    onclick={() =>
                                        (showVerificationStep = false)}
                                    disabled={processing}
                                >
                                    Back
                                </Button>
                                <Button
                                    type="submit"
                                    class="h-11 w-auto flex-1 cursor-pointer rounded-2xl font-semibold"
                                    disabled={processing || code.length < 6}
                                >
                                    Confirm
                                </Button>
                            </div>
                        </div>
                    {/snippet}
                </Form>
            {/if}
        </div>
    </DialogContent>
</Dialog>
