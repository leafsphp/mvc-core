<script>
    import { Link, useForm } from "@inertiajs/svelte";

    import AuthLayout from "@/layouts/auth-layout.svelte";
    import Button from "@/components/form/button.svelte";
    import Input from "@/components/form/input.svelte";
    import InputError from "@/components/form/input-error.svelte";
    import Label from "@/components/form/label.svelte";

    const form = useForm({
        email: "",
        password: "",
    });

    const submit = (e) => {
        e.preventDefault();

        $form.post("/auth/login", {
            onFinish: () => $form.reset("password"),
        });
    };
</script>

<AuthLayout
    title="Sign in"
    heading="Welcome back"
    description="Sign in to your account"
>
    <form onsubmit={submit} class="grid gap-5">
        <div class="grid gap-2">
            <Label for="email">Email</Label>
            <Input
                id="email"
                type="email"
                name="email"
                autocomplete="email"
                placeholder="you@example.com"
                required
                aria-invalid={$form.errors.email || $form.errors.auth ? "true" : undefined}
                value={$form.email}
                oninput={(e) => ($form.email = e.target.value)}
            />
            <InputError message={$form.errors.email || $form.errors.auth} />
        </div>

        <div class="grid gap-2">
            <Label for="password">Password</Label>
            <Input
                id="password"
                placeholder="Your password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
                aria-invalid={$form.errors.password ? "true" : undefined}
                value={$form.password}
                oninput={(e) => ($form.password = e.target.value)}
            />
            <InputError message={$form.errors.password} />
        </div>

        <Button class="w-full" disabled={$form.processing}>Sign in</Button>
    </form>

    <p class="mt-6 text-sm text-muted-foreground">
        Don't have an account?
        <Link
            class="font-medium text-link underline-offset-4 hover:underline"
            href="/auth/register">Sign up</Link
        >
    </p>
</AuthLayout>
