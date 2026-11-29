<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import KeyRound from '@lucide/svelte/icons/key-round';
    import { destroy } from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyRegistrationController';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import Heading from '@/components/Heading.svelte';
    import PasskeyItem from '@/components/PasskeyItem.svelte';
    import PasskeyRegister from '@/components/PasskeyRegister.svelte';
    import type { Passkey } from '@/types/auth';

    export type Props = {
        canManagePasskeys?: boolean;
        passkeys?: Passkey[];
    };

    let { canManagePasskeys = false, passkeys = [] }: Props = $props();

    const handleDelete = (id: number, onError: () => void): void => {
        router.delete(destroy.url(id), {
            preserveScroll: true,
            onError,
        });
    };

    const handleRegisterSuccess = (): void => {
        router.reload();
    };
</script>

{#if canManagePasskeys}
    <SurfaceCard tone="raised" padding="md" class="space-y-6">
        <Heading
            variant="small"
            title="Passkeys"
            description="Manage your passkeys for passwordless sign-in"
        />

        {#if passkeys.length > 0}
            <div class="flex flex-col gap-3">
                {#each passkeys as passkey (passkey.id)}
                    <PasskeyItem {passkey} onDelete={handleDelete} />
                {/each}
            </div>
        {:else}
            <div class="rounded-2xl bg-[var(--surface-subtle)] p-8 text-center">
                <div
                    class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-[#E43D12]"
                >
                    <KeyRound class="size-7" />
                </div>
                <p class="font-semibold text-foreground">No passkeys yet</p>
                <p class="mt-1.5 text-sm text-muted-foreground">
                    Add a passkey to sign in without a password.
                </p>
            </div>
        {/if}

        <PasskeyRegister onSuccess={handleRegisterSuccess} />
    </SurfaceCard>
{/if}
