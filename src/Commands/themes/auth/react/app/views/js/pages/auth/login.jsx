import { Link, useForm } from "@inertiajs/react";

import AuthLayout from "@/layouts/auth-layout";
import Button from "@/components/form/button";
import Input from "@/components/form/input";
import InputError from "@/components/form/input-error";
import Label from "@/components/form/label";

export default function Login() {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: "",
        password: "",
    });

    const submit = (e) => {
        e.preventDefault();

        post("/auth/login", {
            onFinish: () => reset("password"),
        });
    };

    const emailError = errors.email || errors.auth;

    return (
        <AuthLayout
            title="Sign in"
            heading="Welcome back"
            description="Sign in to your account"
        >
            <form onSubmit={submit} className="grid gap-5">
                <div className="grid gap-2">
                    <Label htmlFor="email">Email</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        autoComplete="email"
                        placeholder="you@example.com"
                        autoFocus
                        required
                        aria-invalid={emailError ? "true" : undefined}
                        onChange={(e) => setData("email", e.target.value)}
                    />
                    <InputError message={emailError} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="password">Password</Label>
                    <Input
                        id="password"
                        placeholder="Your password"
                        type="password"
                        name="password"
                        value={data.password}
                        autoComplete="current-password"
                        required
                        aria-invalid={errors.password ? "true" : undefined}
                        onChange={(e) => setData("password", e.target.value)}
                    />
                    <InputError message={errors.password} />
                </div>

                <Button className="w-full" disabled={processing}>
                    Sign in
                </Button>
            </form>

            <p className="mt-6 text-sm text-muted-foreground">
                Don't have an account?{" "}
                <Link
                    className="font-medium text-link underline-offset-4 hover:underline"
                    href="/auth/register"
                >
                    Sign up
                </Link>
            </p>
        </AuthLayout>
    );
}
