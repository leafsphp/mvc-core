<script>
    import { Link, page } from "@inertiajs/svelte";

    import { hasAuth } from "@/utils/has-auth";

    const { appName } = $props();

    // The links in the middle of the bar. Add a page by adding it to this list.
    const links = [
        { href: "/#features", label: "Features" },
        { href: "/#customers", label: "Customers" },
        { href: "/pricing", label: "Pricing" },
    ];

    // The sign-in links only show when Leaf Auth is installed
    const canSignIn = $derived(hasAuth($page.props.auth));
    const signedIn = $derived(!!$page.props.auth?.user);

    const quiet =
        "h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground";
    const ink =
        "inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85";
</script>

<header
    class="sticky top-0 z-30 border-b border-border bg-background/85 backdrop-blur-md"
>
    <div
        class="mx-auto flex h-16 w-full max-w-6xl items-center gap-8 px-4 sm:px-6"
    >
        <Link href="/" class="flex shrink-0 items-center gap-2.5">
            <img
                src="https://leafphp.dev/logo-circle.png"
                alt=""
                class="size-8"
            />
            <span class="font-display text-xl font-semibold tracking-tight"
                >{appName}</span
            >
        </Link>

        <nav aria-label="Main" class="hidden items-center gap-1 md:flex">
            {#each links as link (link.href)}
                <!-- A link to a part of a page is a plain link, so the browser scrolls to it -->
                {#if link.href.includes("#")}
                    <a href={link.href} class="inline-flex {quiet}">
                        {link.label}
                    </a>
                {:else}
                    <Link href={link.href} class="inline-flex {quiet}">
                        {link.label}
                    </Link>
                {/if}
            {/each}
        </nav>

        <div class="ml-auto flex items-center gap-2">
            {#if signedIn}
                <Link href="/dashboard" class={ink}>Dashboard</Link>
            {:else if canSignIn}
                <Link href="/auth/login" class="hidden sm:inline-flex {quiet}">
                    Log in
                </Link>
                <Link href="/auth/register" class={ink}>Get started</Link>
            {:else}
                <Link href="/pricing" class={ink}>See pricing</Link>
            {/if}
        </div>
    </div>
</header>
