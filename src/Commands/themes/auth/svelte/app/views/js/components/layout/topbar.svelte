<script>
    import { Link, page } from "@inertiajs/svelte";

    import AccountMenu from "./account-menu.svelte";
    import { currentPath, links } from "./links";

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
    const current = $derived(currentPath($page.url));
</script>

<!-- The 'header' variant: logo, the menu and the account button in a bar that stays at the top -->
<header class="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
    <div
        class="mx-auto flex h-16 w-full max-w-7xl items-center gap-8 px-4 sm:px-6"
    >
        <Link href="/dashboard" class="flex shrink-0 items-center gap-2.5">
            <img
                src="https://leafphp.dev/logo-circle.png"
                alt=""
                class="size-8"
            />
            <span class="font-display text-xl font-semibold tracking-tight"
                >{appName}</span
            >
        </Link>

        <nav aria-label="Main" class="hidden h-full items-stretch gap-1 md:flex">
            {#each links as link (link.href)}
                <Link
                    href={link.href}
                    aria-current={current === link.href ? "page" : undefined}
                    class="group relative flex items-center gap-2 px-3 text-sm font-medium text-muted-foreground transition-colors after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-t-full after:bg-transparent hover:text-foreground aria-[current=page]:text-foreground aria-[current=page]:after:bg-primary"
                >
                    <link.icon
                        class="size-4 shrink-0 group-aria-[current=page]:text-link"
                    />
                    {link.label}
                </Link>
            {/each}
        </nav>

        <div class="ml-auto flex items-center gap-2">
            <a
                href="https://leafphp.dev/docs/"
                target="_blank"
                rel="noreferrer"
                class="hidden h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex"
            >
                Docs
            </a>

            <AccountMenu />
        </div>
    </div>
</header>
