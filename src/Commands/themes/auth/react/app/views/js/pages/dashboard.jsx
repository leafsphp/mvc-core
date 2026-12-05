import { Head, Link, usePage } from "@inertiajs/react";

import Layout from "@/layouts/app-layout";

// What a new app usually does next. Replace these cards with your own content.
const steps = [
    {
        title: "Make this page yours",
        text: "Everything you see here lives in one file.",
        file: "app/views/js/pages/dashboard.jsx",
    },
    {
        title: "Protect another page",
        text: "Routes inside the auth.required group need a signed-in visitor.",
        file: "app/routes/_auth.php",
    },
    {
        title: "Add a link to the sidebar",
        text: "The sidebar reads its links from a short list.",
        file: "app/views/js/components/layout/header.jsx",
    },
];

export default function Dashboard() {
    const { user } = usePage().props.auth;

    return (
        <Layout
            variant="sidebar"
            breadcrumbs={[
                {
                    title: "Dashboard",
                    href: "/dashboard",
                },
            ]}
        >
            <Head title="Dashboard" />

            <div className="mx-auto w-full max-w-6xl px-4 py-8 md:px-8 md:py-12">
                <h1 className="text-2xl font-semibold">Welcome, {user.name}</h1>

                <div className="mt-8 grid gap-10 xl:grid-cols-[minmax(0,1fr)_19rem]">
                    <section aria-labelledby="next-steps">
                        <h2
                            id="next-steps"
                            className="font-sans text-sm font-semibold tracking-normal"
                        >
                            Where to go next
                        </h2>

                        <ul className="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            {steps.map((step) => (
                                <li
                                    key={step.title}
                                    className="flex min-h-40 flex-col justify-between gap-6 rounded-lg border bg-card p-5"
                                >
                                    <div>
                                        <h3 className="font-sans text-base font-medium tracking-normal">
                                            {step.title}
                                        </h3>
                                        <p className="mt-1 text-sm text-muted-foreground">
                                            {step.text}
                                        </p>
                                    </div>
                                    <code className="break-all font-mono text-xs text-muted-foreground">
                                        {step.file}
                                    </code>
                                </li>
                            ))}
                        </ul>
                    </section>

                    <aside aria-labelledby="account">
                        <div className="flex items-center justify-between gap-4">
                            <h2
                                id="account"
                                className="font-sans text-sm font-semibold tracking-normal"
                            >
                                Your account
                            </h2>
                            <Link
                                href="/settings/profile"
                                className="inline-flex h-8 items-center rounded-md border border-input bg-background px-3 text-[13px] font-medium transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]"
                            >
                                Edit profile
                            </Link>
                        </div>

                        <dl className="mt-4 divide-y text-sm">
                            <div className="flex items-center justify-between gap-4 py-3">
                                <dt className="text-muted-foreground">Name</dt>
                                <dd className="truncate">{user.name}</dd>
                            </div>
                            <div className="flex items-center justify-between gap-4 py-3">
                                <dt className="text-muted-foreground">Email</dt>
                                <dd className="truncate">{user.email}</dd>
                            </div>
                        </dl>
                    </aside>
                </div>
            </div>
        </Layout>
    );
}
