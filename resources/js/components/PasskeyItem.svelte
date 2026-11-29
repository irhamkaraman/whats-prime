<script lang="ts">
    import KeyRound from '@lucide/svelte/icons/key-round';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
        DialogTrigger,
    } from '@/components/ui/dialog';
    import type { Passkey } from '@/types/auth';

    let {
        passkey,
        onDelete,
    }: {
        passkey: Passkey;
        onDelete?: (id: number, onError: () => void) => void;
    } = $props();

    let isDeleting = $state(false);

    const handleDelete = (): void => {
        isDeleting = true;
        onDelete?.(passkey.id, () => {
            isDeleting = false;
        });
    };
</script>

<div
    class="flex items-center justify-between gap-4 rounded-2xl bg-[var(--surface-subtle)] p-4 sm:p-5"
>
    <div class="flex min-w-0 items-center gap-4">
        <div
            class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[var(--surface-raised)] text-[#E43D12]"
        >
            <KeyRound class="size-5" />
        </div>
        <div class="min-w-0 space-y-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="truncate font-semibold tracking-tight text-foreground">
                    {passkey.name}
                </p>
                {#if passkey.authenticator}
                    <span
                        class="inline-flex items-center rounded-full bg-[var(--surface-elevated)] px-2.5 py-0.5 text-[11px] font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        {passkey.authenticator}
                    </span>
                {/if}
            </div>
            <p class="text-sm text-muted-foreground">
                Added {passkey.created_at_diff}
                {#if passkey.last_used_at_diff}
                    <span class="mx-1.5 text-muted-foreground/60">-</span>
                    Last used {passkey.last_used_at_diff}
                {/if}
            </p>
        </div>
    </div>

    <Dialog>
        <DialogTrigger asChild>
            {#snippet children(props)}
                <Button
                    variant="ghost"
                    size="icon"
                    class="min-h-10 min-w-10 shrink-0 cursor-pointer rounded-xl text-destructive hover:bg-destructive/12 hover:text-destructive"
                    onclick={props.onClick as (() => void) | undefined}
                >
                    <Trash2 class="size-4" />
                    <span class="sr-only">Remove</span>
                </Button>
            {/snippet}
        </DialogTrigger>

        <DialogContent class="space-y-6">
            <div class="space-y-2">
                <DialogTitle>Remove passkey</DialogTitle>
                <DialogDescription>
                    Are you sure you want to remove the "{passkey.name}"
                    passkey? You will no longer be able to use it to sign in.
                </DialogDescription>
            </div>
            <DialogFooter class="gap-3">
                <DialogClose asChild>
                    {#snippet children(props)}
                        <Button
                            variant="secondary"
                            class="h-10 rounded-xl"
                            onclick={props.onClick as (() => void) | undefined}
                        >
                            Cancel
                        </Button>
                    {/snippet}
                </DialogClose>
                <Button
                    variant="destructive"
                    class="h-10 rounded-xl"
                    disabled={isDeleting}
                    onclick={handleDelete}
                >
                    {isDeleting ? 'Removing...' : 'Remove passkey'}
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</div>
