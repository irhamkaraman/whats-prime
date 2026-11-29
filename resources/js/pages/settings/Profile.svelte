<script module lang="ts">
    import { edit } from '@/routes/profile';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Profile settings',
                href: edit(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, page } from '@inertiajs/svelte';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import AppHead from '@/components/AppHead.svelte';
    import DeleteUser from '@/components/DeleteUser.svelte';
    import SurfaceCard from '@/components/design/SurfaceCard.svelte';
    import Heading from '@/components/Heading.svelte';
    import InputError from '@/components/InputError.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { send } from '@/routes/verification';

    const user = $derived(page.props.auth.user);
</script>

<AppHead title="Profile settings" />

<h1 class="sr-only">Profile settings</h1>

<div class="space-y-8">
    <SurfaceCard tone="raised" padding="md" class="space-y-6">
        <Heading
            variant="small"
            title="Profile"
            description="Update your name and email address"
        />

        <Form
            {...ProfileController.update.form()}
            class="space-y-5"
            options={{ preserveScroll: true }}
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input
                        id="name"
                        name="name"
                        class="h-11 rounded-2xl"
                        value={user?.name ?? ''}
                        required
                        autocomplete="name"
                        placeholder="Full name"
                    />
                    <InputError message={errors.name} />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        class="h-11 rounded-2xl"
                        value={user?.email ?? ''}
                        required
                        autocomplete="username"
                        placeholder="Email address"
                    />
                    <InputError message={errors.email} />
                </div>

                {#if Boolean(page.props.mustVerifyEmail) && !user?.email_verified_at}
                    <div
                        class="space-y-2 rounded-2xl bg-[var(--surface-subtle)] p-4"
                    >
                        <p class="text-sm text-muted-foreground">
                            Your email address is unverified.
                            <TextLink href={send()} as="button">
                                Click here to re-send the verification email.
                            </TextLink>
                        </p>

                        {#if page.props.status === 'verification-link-sent'}
                            <div
                                class="text-sm font-medium text-emerald-700 dark:text-emerald-300"
                            >
                                A new verification link has been sent to your
                                email address.
                            </div>
                        {/if}
                    </div>
                {/if}

                <div class="flex items-center gap-4 pt-1">
                    <Button
                        type="submit"
                        class="h-11 cursor-pointer rounded-2xl px-6 font-semibold"
                        disabled={processing}
                        data-test="update-profile-button"
                    >
                        Save
                    </Button>
                </div>
            {/snippet}
        </Form>
    </SurfaceCard>

    <DeleteUser />
</div>
