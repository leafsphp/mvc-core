<script setup>
import { computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/auth-layout.vue';
import { Button } from '@/components/form/button';
import { Input, InputError, Label } from '@/components/form/input';

const form = useForm({
    email: '',
    password: '',
});

const emailError = computed(() => form.errors.email || form.errors.auth);

const submit = () => {
    form.post('/auth/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AuthLayout title="Sign in" heading="Welcome back" description="Sign in to your account">
        <form @submit.prevent="submit" class="grid gap-5">
            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input id="email" type="email" name="email" placeholder="you@example.com" autocomplete="email" autofocus required
                    :aria-invalid="emailError ? 'true' : undefined" v-model="form.email" />
                <InputError :message="emailError" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <Input id="password" placeholder="Your password" type="password" name="password" autocomplete="current-password" required
                    :aria-invalid="form.errors.password ? 'true' : undefined" v-model="form.password" />
                <InputError :message="form.errors.password" />
            </div>

            <Button class="w-full" :disabled="form.processing">Sign in</Button>
        </form>

        <p class="mt-6 text-sm text-muted-foreground">
            Don't have an account?
            <Link class="font-medium text-link underline-offset-4 hover:underline" href="/auth/register">Sign up</Link>
        </p>
    </AuthLayout>
</template>
