<script>
    import { Link, useForm } from "@inertiajs/svelte";

    import AuthLayout from "@/layouts/auth-layout.svelte";
    import Button from "@/components/form/button.svelte";
    import Input from "@/components/form/input.svelte";
    import InputError from "@/components/form/input-error.svelte";
    import Label from "@/components/form/label.svelte";

    const { request } = $props();

    const form = useForm({
        name: "",
        email: request?.email || "",
        password: "",
        confirmPassword: "",
        invite: request?.invite || "",
    });

    const submit = (e) => {
        e.preventDefault();

        $form.post("/auth/register", {
            onFinish: () => $form.reset("password", "confirmPassword"),
        });
    };
</script>

<AuthLayout
    title="Create an account"
    heading="Get started"
    description="Create your account"
>
    <form onsubmit={submit} class="grid gap-5">
        <div class="grid gap-2">
            <Label for="name">Name</Label>
            <Input
                id="name"
                placeholder="Ada Mensah"
                name="name"
                autocomplete="name"
                required
                aria-invalid={$form.errors.name ? "true" : undefined}
                value={$form.name}
                oninput={(e) => ($form.name = e.target.value)}
            />
            <InputError message={$form.errors.name} />
        </div>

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
                placeholder="At least 8 characters"
                type="password"
                name="password"
                autocomplete="new-password"
                required
                aria-invalid={$form.errors.password ? "true" : undefined}
                value={$form.password}
                oninput={(e) => ($form.password = e.target.value)}
            />
            <InputError message={$form.errors.password} />
        </div>

        <div class="grid gap-2">
            <Label for="confirmPassword">Confirm password</Label>
            <Input
                id="confirmPassword"
                placeholder="Repeat your password"
                type="password"
                name="confirmPassword"
                autocomplete="new-password"
                required
                aria-invalid={$form.errors.confirmPassword ? "true" : undefined}
                value={$form.confirmPassword}
                oninput={(e) => ($form.confirmPassword = e.target.value)}
            />
            <InputError message={$form.errors.confirmPassword} />
        </div>

        <Button class="w-full" disabled={$form.processing}>
            Create account
        </Button>
    </form>

    <p class="mt-6 text-sm text-muted-foreground">
        Already have an account?
        <Link
            class="font-medium text-link underline-offset-4 hover:underline"
            href="/auth/login">Sign in</Link
        >
    </p>
</AuthLayout>
