<script setup>
import Layout from '@/layouts/app-layout.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import HeadingSmall from '@/components/shared/heading-small.vue';
import { TransitionRoot } from '@headlessui/vue';
import { Button } from '@/components/form/button';
import { Input, InputError, Label } from '@/components/form/input';

const page = usePage();
const user = page.props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});

const submit = () => {
    form.patch('/settings/profile', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Profile settings" />

    <Layout variant="sidebar" :breadcrumbs="[
        {
            title: 'Profile settings',
            href: '/settings/profile',
        },
    ]">
        <div class="space-y-6 p-4 md:p-6">
            <HeadingSmall title="Update profile" description="Update your account information." />

            <form @submit.prevent="submit" class="grid max-w-xl gap-5">
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input id="name" v-model="form.name" required autocomplete="name" />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email</Label>
                    <Input id="email" type="email" v-model="form.email" required autocomplete="email" />
                    <InputError :message="form.errors.email" />
                </div>

                <div class="flex items-center gap-4">
                    <Button :disabled="form.processing">Update account</Button>

                    <TransitionRoot :show="form.recentlySuccessful" enter="transition ease-in-out"
                        enter-from="opacity-0" leave="transition ease-in-out" leave-to="opacity-0">
                        <p class="text-sm text-muted-foreground">Saved.</p>
                    </TransitionRoot>
                </div>
            </form>
        </div>
    </Layout>
</template>
