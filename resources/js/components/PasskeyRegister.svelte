<script lang="ts">
    import { usePasskeyRegister } from '@laravel/passkeys/svelte';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';

    let {
        onSuccess,
    }: {
        onSuccess?: () => void;
    } = $props();

    const getDefaultPasskeyName = (): string => {
        if (typeof navigator === 'undefined') {
            return '';
        }

        const ua = navigator.userAgent;

        const browser = [
            { pattern: /Edg|Edge/, name: 'Edge' },
            { pattern: /OPR|Opera|OPiOS/, name: 'Opera' },
            { pattern: /Firefox|FxiOS/, name: 'Firefox' },
            { pattern: /Chrome|CriOS/, name: 'Chrome' },
            { pattern: /Safari/, name: 'Safari' },
        ].find(({ pattern }) => pattern.test(ua))?.name;

        const os = [
            { pattern: /iPhone/, name: 'iPhone' },
            { pattern: /iPad|Macintosh(?=.*Mobile)/, name: 'iPad' },
            { pattern: /Android/, name: 'Android' },
            { pattern: /Mac/, name: 'Mac' },
            { pattern: /Windows/, name: 'Windows' },
        ].find(({ pattern }) => pattern.test(ua))?.name;

        return [browser, os].filter(Boolean).join(' on ') || '';
    };

    let name = $state(getDefaultPasskeyName());
    let showForm = $state(false);
    const passkeyRegister = usePasskeyRegister({
        onSuccess: () => {
            name = getDefaultPasskeyName();
            showForm = false;
            onSuccess?.();
        },
    });

    const handleSubmit = async (event: SubmitEvent): Promise<void> => {
        event.preventDefault();

        if (!name.trim()) {
            return;
        }

        await passkeyRegister.register(name.trim());
    };

    const handleCancel = (): void => {
        showForm = false;
        name = getDefaultPasskeyName();
    };
</script>

{#if !passkeyRegister.isSupported}
    <div
        class="rounded-2xl bg-[var(--surface-subtle)] px-4 py-3 text-sm text-muted-foreground"
    >
        Passkeys are not supported in this browser.
    </div>
{:else if !showForm}
    <Button
        variant="secondary"
        class="h-11 cursor-pointer rounded-2xl px-5 font-semibold"
        onclick={() => (showForm = true)}
    >
        <KeyRound class="size-4 text-[#E43D12]" />
        Add passkey
    </Button>
{:else}
    <form
        onsubmit={handleSubmit}
        class="space-y-5 rounded-3xl bg-[var(--surface-subtle)] p-5 sm:p-6"
    >
        <div class="grid gap-2">
            <Label for="passkey-name">Passkey name</Label>
            <Input
                id="passkey-name"
                type="text"
                bind:value={name}
                placeholder="e.g., MacBook Pro, iPhone"
                class="h-11 rounded-2xl bg-[var(--surface-raised)]"
                autofocus
            />
            <p class="text-xs leading-relaxed text-muted-foreground">
                A name helps you identify this passkey later.
            </p>
        </div>

        {#if passkeyRegister.error}
            <InputError message={passkeyRegister.error} />
        {/if}

        <div class="flex flex-wrap gap-3">
            <Button
                type="submit"
                class="h-11 cursor-pointer rounded-2xl px-5 font-semibold"
                disabled={passkeyRegister.isLoading || !name.trim()}
            >
                {passkeyRegister.isLoading
                    ? 'Registering...'
                    : 'Register passkey'}
            </Button>
            <Button
                type="button"
                variant="ghost"
                class="h-11 cursor-pointer rounded-2xl px-4"
                onclick={handleCancel}
            >
                Cancel
            </Button>
        </div>
    </form>
{/if}
