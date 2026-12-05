<script setup>
import { computed } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Check } from 'lucide-vue-next';
import Layout from '@/layouts/app-layout.vue';
import { Button } from '@/components/form/button';
import { Input, InputError, Label } from '@/components/form/input';

const props = defineProps({
    saved: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const initial = computed(() => (user.value?.name || '?').charAt(0).toUpperCase());

const joined = computed(() => {
    if (!user.value?.created_at) return null;

    const date = new Date(String(user.value.created_at).replace(' ', 'T'));

    if (isNaN(date)) return null;

    const parts = new Intl.DateTimeFormat('en', { day: 'numeric', month: 'long', year: 'numeric' }).formatToParts(date);
    const { day, month, year } = Object.fromEntries(parts.map((part) => [part.type, part.value]));

    return `${day} ${month} ${year}`;
});

const form = useForm({
    name: user.value.name,
    email: user.value.email,
});

const nameError = computed(() => form.errors.name || form.errors.auth);
const wasSaved = computed(() => props.saved || form.recentlySuccessful);

const submit = () => {
    form.patch('/settings/profile', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Layout title="Profile settings">
        <div class="grid gap-4 *:min-w-0 lg:grid-cols-6">
            <!-- Who is signed in -->
            <div class="grid content-start gap-4 lg:col-span-2">
                <section class="rounded-xl bg-primary/10 p-6 sm:p-8" aria-label="Your account">
                    <span class="flex size-20 items-center justify-center rounded-full bg-primary font-display text-4xl font-semibold text-primary-foreground"
                        aria-hidden="true">{{ initial }}</span>

                    <p class="mt-8 truncate font-display text-2xl font-semibold tracking-tight">{{ user.name }}</p>
                    <p class="truncate text-sm text-muted-foreground">{{ user.email }}</p>

                    <p v-if="joined" class="mt-6 text-sm text-muted-foreground">Joined {{ joined }}</p>
                </section>

                <section class="flex items-center justify-between gap-4 rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:px-8"
                    aria-label="Session">
                    <p class="text-sm text-muted-foreground">Done for now?</p>
                    <Link method="post" as="button" href="/auth/logout"
                        class="inline-flex h-9 items-center rounded-md border border-input px-3 text-sm font-medium transition-colors hover:border-foreground/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                        Log out
                    </Link>
                </section>
            </div>

            <!-- The form -->
            <section class="flex flex-col rounded-xl border bg-card dark:bg-white/[0.04] lg:col-span-4" aria-labelledby="profile">
                <div class="p-6 sm:p-8">
                    <h2 id="profile" class="text-2xl font-semibold">Your details</h2>
                    <p class="mt-1 text-sm text-muted-foreground">Change the name and email on your account.</p>

                    <p v-if="wasSaved" role="status"
                        class="mt-6 flex items-center gap-2.5 rounded-md bg-success/10 px-3.5 py-2.5 text-sm font-medium text-success">
                        <Check class="size-4 shrink-0" :stroke-width="2.5" />
                        Your profile was updated.
                    </p>
                </div>

                <form @submit.prevent="submit" class="flex flex-1 flex-col">
                    <div class="grid gap-5 px-6 pb-8 sm:grid-cols-2 sm:px-8">
                        <div class="grid gap-2">
                            <Label for="name">Name</Label>
                            <Input id="name" placeholder="Ada Mensah" name="name" autocomplete="name" required
                                :aria-invalid="nameError ? 'true' : undefined" v-model="form.name" />
                            <InputError :message="nameError" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="email">Email</Label>
                            <Input id="email" placeholder="you@example.com" name="email" type="email" autocomplete="email" required
                                :aria-invalid="form.errors.email ? 'true' : undefined" v-model="form.email" />
                            <InputError :message="form.errors.email" />
                        </div>
                    </div>

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t px-6 py-4 sm:px-8">
                        <p class="text-sm text-muted-foreground">You sign in with this email.</p>
                        <Button :disabled="form.processing">Save changes</Button>
                    </div>
                </form>
            </section>
        </div>
    </Layout>
</template>
