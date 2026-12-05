<script>
    import { Link, page } from "@inertiajs/svelte";

    import Layout from "@/layouts/app-layout.svelte";

    const user = $page.props.auth.user;

    // What a new app usually does next. Replace these cards with your own content.
    const steps = [
        {
            title: "Make this page yours",
            text: "Everything you see here lives in one file.",
            file: "app/views/js/pages/dashboard.svelte",
        },
        {
            title: "Protect another page",
            text: "Routes inside the auth.required group need a signed-in visitor.",
            file: "app/routes/_auth.php",
        },
        {
            title: "Add a link to the menu",
            text: "The links in the top menu live in the header component.",
            file: "app/views/js/components/layout/header.svelte",
        },
    ];
</script>

<svelte:head>
    <title>Dashboard</title>
</svelte:head>

<Layout
    breadcrumbs={[
        {
            title: "Dashboard",
            href: "/dashboard",
        },
    ]}
>
    <div class="mx-auto w-full max-w-6xl px-4 py-8 md:px-8 md:py-12">
        <h1 class="text-2xl font-semibold">Welcome, {user.name}</h1>

        <div class="mt-8 grid gap-10 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <section aria-labelledby="next-steps">
                <h2
                    id="next-steps"
                    class="font-sans text-sm font-semibold tracking-normal"
                >
                    Where to go next
                </h2>

                <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {#each steps as step (step.title)}
                        <li
                            class="flex min-h-40 flex-col justify-between gap-6 rounded-lg border bg-card p-5"
                        >
                            <div>
                                <h3
                                    class="font-sans text-base font-medium tracking-normal"
                                >
                                    {step.title}
                                </h3>
                                <p class="mt-1 text-sm text-muted-foreground">
                                    {step.text}
                                </p>
                            </div>
                            <code
                                class="break-all font-mono text-xs text-muted-foreground"
                                >{step.file}</code
                            >
                        </li>
                    {/each}
                </ul>
            </section>

            <aside aria-labelledby="account">
                <div class="flex items-center justify-between gap-4">
                    <h2
                        id="account"
                        class="font-sans text-sm font-semibold tracking-normal"
                    >
                        Your account
                    </h2>
                    <Link
                        href="/settings/profile"
                        class="inline-flex h-8 items-center rounded-md border border-input bg-background px-3 text-[13px] font-medium transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]"
                    >
                        Edit profile
                    </Link>
                </div>

                <dl class="mt-4 divide-y text-sm">
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-muted-foreground">Name</dt>
                        <dd class="truncate">{user.name}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-muted-foreground">Email</dt>
                        <dd class="truncate">{user.email}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
</Layout>
