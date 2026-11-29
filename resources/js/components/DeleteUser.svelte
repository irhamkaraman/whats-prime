<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import TriangleAlert from '@lucide/svelte/icons/triangle-alert';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import Heading from '@/components/Heading.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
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
    import { Label } from '@/components/ui/label';
</script>

<SurfaceCard tone="raised" padding="md" class="space-y-6">
    <Heading
        variant="small"
        title="Delete account"
        description="Delete your account and all of its resources"
    />

    <div
        class="space-y-4 rounded-2xl bg-[#D6536D]/12 p-5 sm:p-6 dark:bg-[#D6536D]/16"
    >
        <div
            class="flex items-start gap-3 text-[#9E1F3B] dark:text-[#FFA2B6]"
        >
            <TriangleAlert class="mt-0.5 size-5 shrink-0" />
            <div class="space-y-1">
                <p class="font-semibold">Warning</p>
                <p class="text-sm leading-relaxed">
                    Please proceed with caution, this cannot be undone.
                </p>
            </div>
        </div>

        <Dialog>
            <DialogTrigger asChild>
                {#snippet children(props)}
                    <Button
                        variant="destructive"
                        class="h-11 cursor-pointer rounded-2xl px-5 font-semibold"
                        data-test="delete-user-button"
                        onclick={props.onClick as (() => void) | undefined}
                    >
                        Delete account
                    </Button>
                {/snippet}
            </DialogTrigger>
            <DialogContent class="space-y-6">
                <Form
                    {...ProfileController.destroy.form()}
                    class="space-y-6"
                    options={{ preserveScroll: true }}
                >
                    {#snippet children({ errors, processing })}
                        <div class="space-y-2">
                            <DialogTitle>
                                Are you sure you want to delete your account?
                            </DialogTitle>
                            <DialogDescription>
                                Once your account is deleted, all of its
                                resources and data will also be permanently
                                deleted. Please enter your password to confirm
                                you would like to permanently delete your
                                account.
                            </DialogDescription>
                        </div>

                        <div class="grid gap-2">
                            <Label for="delete_account_password" class="sr-only">
                                Password
                            </Label>
                            <PasswordInput
                                id="delete_account_password"
                                name="password"
                                placeholder="Password"
                            />
                            <InputError message={errors.password} />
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
                                type="submit"
                                variant="destructive"
                                class="h-10 cursor-pointer rounded-xl font-semibold"
                                disabled={processing}
                                data-test="confirm-delete-user-button"
                            >
                                Delete account
                            </Button>
                        </DialogFooter>
                    {/snippet}
                </Form>
            </DialogContent>
        </Dialog>
    </div>
</SurfaceCard>
