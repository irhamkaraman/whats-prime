<script lang="ts">
    import type { FormComponentProps } from '@inertiajs/core';
    import { Form } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
    } from '@/components/ui/dialog';

    export type ConfirmFormConfig = {
        action: FormComponentProps['action'];
        method: FormComponentProps['method'];
    };

    let {
        open = $bindable(false),
        title,
        description,
        confirmLabel = 'Confirm',
        cancelLabel = 'Cancel',
        destructive = false,
        processing = false,
        onConfirm,
        confirmForm,
        trigger,
        children: content,
    }: {
        open?: boolean;
        title: string;
        description: string;
        confirmLabel?: string;
        cancelLabel?: string;
        destructive?: boolean;
        processing?: boolean;
        onConfirm?: () => void;
        confirmForm?: ConfirmFormConfig;
        trigger?: Snippet<[{ openDialog: () => void }]>;
        children?: Snippet;
    } = $props();

    function openDialog(): void {
        open = true;
    }

    function closeDialog(): void {
        open = false;
    }
</script>

{#if trigger}
    {@render trigger({ openDialog })}
{/if}

<Dialog bind:open>
    <DialogContent class="space-y-6">
        {#if confirmForm}
            <Form
                action={confirmForm.action}
                method={confirmForm.method}
                class="space-y-6"
                options={{ preserveScroll: true }}
                onSuccess={closeDialog}
            >
                {#snippet children({ processing: formProcessing })}
                    <div class="space-y-2">
                        <DialogTitle>{title}</DialogTitle>
                        <DialogDescription>{description}</DialogDescription>
                    </div>

                    {@render content?.()}

                    <DialogFooter class="gap-3">
                        <DialogClose asChild>
                            {#snippet children(closeProps)}
                                <Button
                                    variant="secondary"
                                    onclick={closeProps.onClick as (() => void) | undefined}
                                >
                                    {cancelLabel}
                                </Button>
                            {/snippet}
                        </DialogClose>

                        <Button
                            type="submit"
                            variant={destructive ? 'destructive' : 'default'}
                            disabled={processing || formProcessing}
                        >
                            {confirmLabel}
                        </Button>
                    </DialogFooter>
                {/snippet}
            </Form>
        {:else}
            <div class="space-y-2">
                <DialogTitle>{title}</DialogTitle>
                <DialogDescription>{description}</DialogDescription>
            </div>

            {@render content?.()}

            <DialogFooter class="gap-3">
                <DialogClose asChild>
                    {#snippet children(closeProps)}
                        <Button
                            variant="secondary"
                            onclick={closeProps.onClick as (() => void) | undefined}
                        >
                            {cancelLabel}
                        </Button>
                    {/snippet}
                </DialogClose>

                <Button
                    type="button"
                    variant={destructive ? 'destructive' : 'default'}
                    disabled={processing}
                    onclick={() => {
                        onConfirm?.();
                        closeDialog();
                    }}
                >
                    {confirmLabel}
                </Button>
            </DialogFooter>
        {/if}
    </DialogContent>
</Dialog>
