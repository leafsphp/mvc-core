<script>
    import { Link, page } from "@inertiajs/svelte";

    import { currentPath, links } from "./links";

    const { variant = "sidebar" } = $props();

    const current = $derived(currentPath($page.url));
</script>

<nav
    aria-label="Main"
    class="fixed inset-x-0 bottom-0 z-30 border-t bg-background/90 backdrop-blur-md {variant ===
    'header'
        ? 'md:hidden'
        : 'lg:hidden'}"
>
    <div class="mx-auto flex h-16 max-w-xs items-center justify-around">
        {#each links as link (link.href)}
            <Link
                href={link.href}
                aria-current={current === link.href ? "page" : undefined}
                class="flex flex-col items-center gap-1 px-4 text-xs font-medium text-muted-foreground transition-colors hover:text-foreground aria-[current=page]:text-link"
            >
                <link.icon class="size-5" />
                {link.label}
            </Link>
        {/each}
    </div>
</nav>
