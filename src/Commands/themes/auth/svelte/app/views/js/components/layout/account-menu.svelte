<script>
    import { Link, page } from "@inertiajs/svelte";
    import { ChevronDown } from "lucide-svelte";

    const { withName = false } = $props();

    const user = $derived($page.props.auth.user);
    const initial = $derived((user?.name || "?").charAt(0).toUpperCase());

    let open = $state(false);
    let menu = $state();

    const closeOnOutsideClick = (e) => {
        if (open && menu && !menu.contains(e.target)) {
            open = false;
        }
    };

    const closeOnEscape = (e) => {
        if (e.key === "Escape") {
            open = false;
        }
    };
</script>

<svelte:window onclick={closeOnOutsideClick} onkeydown={closeOnEscape} />

<div class="relative shrink-0" bind:this={menu}>
    <button
        type="button"
        onclick={() => (open = !open)}
        aria-haspopup="menu"
        aria-expanded={open}
        class="flex items-center gap-2.5 rounded-full p-1 text-left transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring {withName
            ? 'sm:pr-3'
            : ''}"
    >
        <span class="sr-only">Account menu</span>
        <span
            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground"
            aria-hidden="true">{initial}</span
        >

        {#if withName}
            <span
                class="hidden max-w-40 truncate text-sm font-medium sm:block"
                aria-hidden="true">{user?.name}</span
            >
            <ChevronDown
                class="hidden size-4 shrink-0 text-muted-foreground sm:block"
                aria-hidden="true"
            />
        {/if}
    </button>

    {#if open}
        <div
            role="menu"
            class="absolute right-0 top-full z-50 mt-2 w-60 rounded-xl border bg-popover p-1.5 text-sm text-popover-foreground shadow-lg"
        >
            <div class="px-2.5 py-2">
                <p class="truncate font-medium">{user?.name}</p>
                <p class="truncate text-xs text-muted-foreground">
                    {user?.email}
                </p>
            </div>

            <div class="-mx-1.5 my-1 h-px bg-border"></div>

            <Link
                role="menuitem"
                href="/settings/profile"
                onclick={() => (open = false)}
                class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent"
            >
                Profile settings
            </Link>
            <a
                role="menuitem"
                href="https://leafphp.dev/docs/"
                target="_blank"
                rel="noreferrer"
                class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent"
            >
                Documentation
            </a>

            <div class="-mx-1.5 my-1 h-px bg-border"></div>

            <Link
                as="button"
                method="post"
                href="/auth/logout"
                role="menuitem"
                class="flex w-full items-center rounded-md px-2.5 py-2 text-left transition-colors hover:bg-accent"
            >
                Log out
            </Link>
        </div>
    {/if}
</div>
