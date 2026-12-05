import { Link, useForm } from "@inertiajs/react";

import AuthLayout from "@/layouts/auth-layout";
import Button from "@/components/form/button";
import Input from "@/components/form/input";
import InputError from "@/components/form/input-error";
import Label from "@/components/form/label";

export default function Register() {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
        email: "",
        password: "",
        confirmPassword: "",
    });

    const submit = (e) => {
        e.preventDefault();

        post("/auth/register", {
            onFinish: () => reset("password", "confirmPassword"),
        });
    };

    const emailError = errors.email || errors.auth;

    return (
        <AuthLayout
            title="Create an account"
            heading="Get started"
            description="Create your account"
        >
            <form onSubmit={submit} className="grid gap-5">
                <div className="grid gap-2">
                    <Label htmlFor="name">Name</Label>
                    <Input
                        id="name"
                        placeholder="Ada Mensah"
                        name="name"
                        value={data.name}
                        autoComplete="name"
                        autoFocus
                        required
                        aria-invalid={errors.name ? "true" : undefined}
                        onChange={(e) => setData("name", e.target.value)}
                    />
                    <InputError message={errors.name} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="email">Email</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        value={data.email}
                        autoComplete="email"
                        placeholder="you@example.com"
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
                        placeholder="At least 8 characters"
                        type="password"
                        name="password"
                        value={data.password}
                        autoComplete="new-password"
                        required
                        aria-invalid={errors.password ? "true" : undefined}
                        onChange={(e) => setData("password", e.target.value)}
                    />
                    <InputError message={errors.password} />
                </div>

                <div className="grid gap-2">
                    <Label htmlFor="confirmPassword">Confirm password</Label>
                    <Input
                        id="confirmPassword"
                        placeholder="Repeat your password"
                        type="password"
                        name="confirmPassword"
                        value={data.confirmPassword}
                        autoComplete="new-password"
                        required
                        aria-invalid={
                            errors.confirmPassword ? "true" : undefined
                        }
                        onChange={(e) =>
                            setData("confirmPassword", e.target.value)
                        }
                    />
                    <InputError message={errors.confirmPassword} />
                </div>

                <Button className="w-full" disabled={processing}>
                    Create account
                </Button>
            </form>

            <p className="mt-6 text-sm text-muted-foreground">
                Already have an account?{" "}
                <Link
                    className="font-medium text-link underline-offset-4 hover:underline"
                    href="/auth/login"
                >
                    Sign in
                </Link>
            </p>
        </AuthLayout>
    );
}
