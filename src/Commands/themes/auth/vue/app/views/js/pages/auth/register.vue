<script setup>
import { computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AuthLayout from '@/layouts/auth-layout.vue';
import { Button } from '@/components/form/button';
import { Input, InputError, Label } from '@/components/form/input';

const form = useForm({
    name: '',
    email: '',
    password: '',
    confirmPassword: '',
});

const emailError = computed(() => form.errors.email || form.errors.auth);

const submit = () => {
    form.post('/auth/register', {
        onFinish: () => form.reset('password', 'confirmPassword'),
    });
};
</script>

<template>
    <AuthLayout title="Create an account" heading="Get started" description="Create your account">
        <form @submit.prevent="submit" class="grid gap-5">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input id="name" placeholder="Ada Mensah" name="name" autocomplete="name" autofocus required
                    :aria-invalid="form.errors.name ? 'true' : undefined" v-model="form.name" />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input id="email" type="email" name="email" placeholder="you@example.com" autocomplete="email" required
                    :aria-invalid="emailError ? 'true' : undefined" v-model="form.email" />
                <InputError :message="emailError" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Password</Label>
                <Input id="password" placeholder="At least 8 characters" type="password" name="password" autocomplete="new-password" required
                    :aria-invalid="form.errors.password ? 'true' : undefined" v-model="form.password" />
                <InputError :message="form.errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="confirmPassword">Confirm password</Label>
                <Input id="confirmPassword" placeholder="Repeat your password" type="password" name="confirmPassword" autocomplete="new-password" required
                    :aria-invalid="form.errors.confirmPassword ? 'true' : undefined" v-model="form.confirmPassword" />
                <InputError :message="form.errors.confirmPassword" />
            </div>

            <Button class="w-full" :disabled="form.processing">Create account</Button>
        </form>

        <p class="mt-6 text-sm text-muted-foreground">
            Already have an account?
            <Link class="font-medium text-link underline-offset-4 hover:underline" href="/auth/login">Sign in</Link>
        </p>
    </AuthLayout>
</template>
