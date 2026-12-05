import { Link, useForm, usePage } from "@inertiajs/react";
import { Check } from "lucide-react";

import Button from "@/components/form/button";
import Input from "@/components/form/input";
import InputError from "@/components/form/input-error";
import Label from "@/components/form/label";
import Layout from "@/layouts/app-layout";

const months = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

export default function Profile({ name, email, saved }) {
    const { user } = usePage().props.auth;

    const { data, setData, patch, errors, processing } = useForm({
        name: name ?? "",
        email: email ?? "",
    });

    const initial = (user.name ?? "?").charAt(0).toUpperCase();
    const nameError = errors.name || errors.auth;

    const joined = user.created_at
        ? new Date(String(user.created_at).replace(" ", "T"))
        : null;

    const submit = (e) => {
        e.preventDefault();

        patch("/settings/profile");
    };

    return (
        <Layout title="Profile settings">
            <div className="grid gap-4 *:min-w-0 lg:grid-cols-6">
                {/* Who is signed in */}
                <div className="grid content-start gap-4 lg:col-span-2">
                    <section
                        className="rounded-xl bg-primary/10 p-6 sm:p-8"
                        aria-label="Your account"
                    >
                        <span
                            className="flex size-20 items-center justify-center rounded-full bg-primary font-display text-4xl font-semibold text-primary-foreground"
                            aria-hidden="true"
                        >
                            {initial}
                        </span>

                        <p className="mt-8 truncate font-display text-2xl font-semibold tracking-tight">
                            {user.name}
                        </p>
                        <p className="truncate text-sm text-muted-foreground">
                            {user.email}
                        </p>

                        {joined && (
                            <p className="mt-6 text-sm text-muted-foreground">
                                Joined {joined.getDate()}{" "}
                                {months[joined.getMonth()]}{" "}
                                {joined.getFullYear()}
                            </p>
                        )}
                    </section>

                    <section
                        className="flex items-center justify-between gap-4 rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:px-8"
                        aria-label="Session"
                    >
                        <p className="text-sm text-muted-foreground">
                            Done for now?
                        </p>
                        <Link
                            href="/auth/logout"
                            method="post"
                            as="button"
                            className="inline-flex h-9 items-center rounded-md border border-input px-3 text-sm font-medium transition-colors hover:border-foreground/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                        >
                            Log out
                        </Link>
                    </section>
                </div>

                {/* The form */}
                <section
                    className="flex flex-col rounded-xl border bg-card dark:bg-white/[0.04] lg:col-span-4"
                    aria-labelledby="profile"
                >
                    <div className="p-6 sm:p-8">
                        <h2 id="profile" className="text-2xl font-semibold">
                            Your details
                        </h2>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Change the name and email on your account.
                        </p>

                        {saved && (
                            <p
                                role="status"
                                className="mt-6 flex items-center gap-2.5 rounded-md bg-success/10 px-3.5 py-2.5 text-sm font-medium text-success"
                            >
                                <Check
                                    className="size-4 shrink-0"
                                    strokeWidth={2.5}
                                />
                                Your profile was updated.
                            </p>
                        )}
                    </div>

                    <form onSubmit={submit} className="flex flex-1 flex-col">
                        <div className="grid gap-5 px-6 pb-8 sm:grid-cols-2 sm:px-8">
                            <div className="grid gap-2">
                                <Label
                                    htmlFor="name"
                                    className="leading-normal"
                                >
                                    Name
                                </Label>
                                <Input
                                    id="name"
                                    placeholder="Ada Mensah"
                                    name="name"
                                    value={data.name}
                                    autoComplete="name"
                                    required
                                    aria-invalid={
                                        nameError ? "true" : undefined
                                    }
                                    onChange={(e) =>
                                        setData("name", e.target.value)
                                    }
                                />
                                <InputError message={nameError} />
                            </div>

                            <div className="grid gap-2">
                                <Label
                                    htmlFor="email"
                                    className="leading-normal"
                                >
                                    Email
                                </Label>
                                <Input
                                    id="email"
                                    placeholder="you@example.com"
                                    name="email"
                                    type="email"
                                    value={data.email}
                                    autoComplete="email"
                                    required
                                    aria-invalid={
                                        errors.email ? "true" : undefined
                                    }
                                    onChange={(e) =>
                                        setData("email", e.target.value)
                                    }
                                />
                                <InputError message={errors.email} />
                            </div>
                        </div>

                        <div className="mt-auto flex flex-wrap items-center justify-between gap-4 border-t px-6 py-4 sm:px-8">
                            <p className="text-sm text-muted-foreground">
                                You sign in with this email.
                            </p>
                            <Button disabled={processing}>Save changes</Button>
                        </div>
                    </form>
                </section>
            </div>
        </Layout>
    );
}
