<script>
    import { Link } from "@inertiajs/svelte";

    import AccountMenu from "@/components/layout/account-menu.svelte";
    import BottomNav from "@/components/layout/bottom-nav.svelte";
    import Sidebar from "@/components/layout/sidebar.svelte";
    import Topbar from "@/components/layout/topbar.svelte";

    // 'sidebar' puts the menu down the left side. 'header' puts it in a bar across the top.
    // A page picks one with <Layout variant="header" title="...">.
    // The menu links both variants read live in components/layout/links.js.
    const { variant = "sidebar", title, children } = $props();
</script>

<svelte:head>
    <title>{title}</title>
</svelte:head>

<div class="min-h-svh bg-sidebar">
    {#if variant === "header"}
        <Topbar />

        <main class="mx-auto w-full max-w-7xl px-4 pb-24 pt-8 sm:px-6 md:pb-16">
            <h1 class="sr-only">{title}</h1>

            {@render children()}
        </main>
    {:else}
        <Sidebar />

        <div class="lg:pl-60">
            <main
                class="mx-auto w-full max-w-6xl px-4 pb-24 pt-6 sm:px-8 lg:pb-12 lg:pt-10"
            >
                <div class="mb-8 flex items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <Link
                            href="/dashboard"
                            class="shrink-0 lg:hidden"
                            aria-label="Dashboard"
                        >
                            <img
                                src="https://leafphp.dev/logo-circle.png"
                                alt=""
                                class="size-9"
                            />
                        </Link>
                        <h1 class="truncate text-3xl font-semibold lg:text-4xl">
                            {title}
                        </h1>
                    </div>

                    <AccountMenu withName />
                </div>

                {@render children()}
            </main>
        </div>
    {/if}

    <!-- Phones get the menu as a bar along the bottom, whichever variant is in use -->
    <BottomNav {variant} />
</div>
