<script>
    import { page } from "@inertiajs/svelte";

    import Layout from "@/layouts/app-layout.svelte";

    const user = $page.props.auth?.user;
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
    <div class="p-4 md:p-6">
        <div class="rounded-lg border bg-card p-6">
            <h1 class="text-xl font-semibold">
                Welcome{user?.name ? `, ${user.name}` : ""}
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">You're signed in.</p>
        </div>
    </div>
</Layout>
