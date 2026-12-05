<script>
    import { Link } from "@inertiajs/svelte";

    const { title = "Blog", description, children } = $props();

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
    const year = new Date().getFullYear();
</script>

<svelte:head>
    <title>{title} - {appName}</title>
    {#if description}
        <meta name="description" content={description} />
    {/if}
</svelte:head>

<!--
    The blog's header and footer. The colours come from the app theme
    in app/views/css/app.css, so the blog follows the rest of your app.
-->
<div class="bg-sidebar leading-[1.7] text-foreground">
    <div class="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
        <header class="flex items-center justify-between gap-4 py-6">
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-tight"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-8"
                />
                <span>{appName}</span>
            </Link>
            <nav aria-label="Main">
                <Link
                    href="/blog"
                    class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-primary/10 hover:text-foreground dark:hover:bg-primary/[0.14]"
                >
                    Blog
                </Link>
            </nav>
        </header>

        <main class="flex-1 pb-18 pt-10">
            {@render children()}
        </main>

        <footer
            class="border-t border-input py-6 text-sm text-muted-foreground dark:border-border"
        >
            &copy; {year}
            {appName}
        </footer>
    </div>
</div>
