<script>
    import { Link } from "@inertiajs/svelte";

    const { appName } = $props();

    const year = new Date().getFullYear();

    // The link columns. Remove a link if your app does not have that page.
    const columns = [
        {
            heading: "Product",
            links: [
                { href: "/#features", label: "Features" },
                { href: "/#customers", label: "Customers" },
                { href: "/pricing", label: "Pricing" },
            ],
        },
        {
            heading: "Resources",
            links: [
                { href: "/blog", label: "Blog" },
                { href: "/contact", label: "Contact" },
            ],
        },
        {
            heading: "Legal",
            links: [
                { href: "/privacy", label: "Privacy" },
                { href: "/terms", label: "Terms" },
            ],
        },
    ];

    const columnLink =
        "text-muted-foreground transition-colors hover:text-foreground";
</script>

<footer class="border-t border-border">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <p
            class="border-b border-border py-6 text-center text-sm text-muted-foreground"
        >
            <span class="font-medium text-foreground"
                >Add a line that builds trust.</span
            >
            Say where data is kept or who stands behind the product.
            <Link
                href="/privacy"
                class="font-medium text-link underline-offset-4 hover:underline"
                >Privacy</Link
            >
        </p>

        <div class="grid gap-12 py-14 md:grid-cols-[2fr_3fr]">
            <div>
                <Link href="/" class="flex items-center gap-2.5">
                    <img
                        src="https://leafphp.dev/logo-circle.png"
                        alt=""
                        class="size-8"
                    />
                    <span
                        class="font-display text-xl font-semibold tracking-tight"
                        >{appName}</span
                    >
                </Link>
                <p class="mt-4 max-w-xs text-sm text-muted-foreground">
                    Repeat your one-line description here, for visitors who
                    scroll to the bottom first.
                </p>
            </div>

            <nav
                aria-label="Footer"
                class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3"
            >
                {#each columns as column (column.heading)}
                    <div>
                        <p class="font-medium">{column.heading}</p>
                        <ul class="mt-4 grid gap-3">
                            {#each column.links as link (link.href)}
                                <li>
                                    {#if link.href.includes("#")}
                                        <a href={link.href} class={columnLink}
                                            >{link.label}</a
                                        >
                                    {:else}
                                        <Link
                                            href={link.href}
                                            class={columnLink}
                                            >{link.label}</Link
                                        >
                                    {/if}
                                </li>
                            {/each}
                        </ul>
                    </div>
                {/each}
            </nav>
        </div>

        <p class="border-t border-border py-6 text-sm text-muted-foreground">
            &copy; {year}
            {appName}
        </p>
    </div>
</footer>
