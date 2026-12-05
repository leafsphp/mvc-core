<script>
    import { Link, page } from "@inertiajs/svelte";

    const { appName, title, lead, updated, sections = [] } = $props();

    const year = new Date().getFullYear();
    const currentPath = $derived(($page.url || "/").split(/[?#]/)[0]);

    const pages = [
        { href: "/privacy", label: "Privacy" },
        { href: "/terms", label: "Terms" },
    ];

    const wrap = "mx-auto w-full max-w-6xl px-4 sm:px-6";
</script>

<svelte:head>
    <title>{title} - {appName}</title>
</svelte:head>

<!--
    The legal pages are set to look like the landing page: the same bar, colours and footer.
    The colours come from the app theme in app/views/css/app.css, so these pages follow the rest of your app.
-->
<div class="bg-background leading-[1.75] text-foreground">
    <header
        class="sticky top-0 z-10 border-b border-border bg-background/85 backdrop-blur-md"
    >
        <div class="{wrap} flex h-16 items-center gap-3 sm:gap-8">
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-8"
                />
                <span>{appName}</span>
            </Link>

            <nav class="flex gap-1" aria-label="Legal pages">
                {#each pages as item (item.href)}
                    <Link
                        href={item.href}
                        aria-current={currentPath === item.href
                            ? "page"
                            : undefined}
                        class="inline-flex h-9 items-center rounded-[10px] px-3 text-sm font-medium transition-colors hover:bg-accent hover:text-foreground {currentPath ===
                        item.href
                            ? 'text-foreground'
                            : 'text-muted-foreground'}"
                    >
                        {item.label}
                    </Link>
                {/each}
            </nav>

            <Link
                href="/"
                class="ml-auto hidden h-9 items-center whitespace-nowrap rounded-[10px] bg-foreground px-4 text-sm font-semibold text-background transition-opacity hover:opacity-85 sm:inline-flex"
            >
                Back to home
            </Link>
        </div>
    </header>

    <div class="border-b border-border pb-16 pt-10">
        <div class={wrap}>
            <p class="flex gap-2.5 text-[15px] text-muted-foreground">
                <span>Legal</span>
                <span class="opacity-50" aria-hidden="true">/</span>
                <span>{title}</span>
            </p>
            <h1
                class="mt-6 text-[40px] font-medium leading-[1.15] tracking-[-0.02em] sm:text-[56px]"
            >
                {title}
            </h1>
        </div>
    </div>

    <main class="pb-28 pt-16">
        <div class={wrap}>
            <p
                class="inline-flex h-10 items-center rounded-[10px] border border-border px-4 text-[15px]"
            >
                Last updated {updated}
            </p>

            <div class="max-w-4xl">
                <p class="mt-8 text-lg leading-[1.75]">{lead}</p>

                <div>
                    {#each sections as section (section.id)}
                        <section id={section.id} class="mt-12 scroll-mt-[88px]">
                            <h2
                                class="text-[26px] font-medium leading-[1.15] tracking-[-0.02em]"
                            >
                                {section.title}
                            </h2>

                            {#if section.todo}
                                <!-- A section you still need to write. Remove `todo: true` from the section once you have. -->
                                <div
                                    class="mt-3.5 rounded-[10px] border border-dashed border-muted-foreground px-[18px] py-4"
                                >
                                    <strong
                                        class="block text-xs font-semibold uppercase tracking-[0.06em] text-muted-foreground"
                                        >To write</strong
                                    >
                                    <p class="mt-1.5 text-base leading-[1.75]">
                                        {section.text}
                                    </p>
                                </div>
                            {:else}
                                <p
                                    class="mt-3 text-[17px] leading-[1.75] text-muted-foreground [&_a]:text-link [&_a]:underline [&_a]:underline-offset-[3px]"
                                >
                                    {@html section.text}
                                </p>
                            {/if}
                        </section>
                    {/each}
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-border">
        <div
            class="{wrap} flex flex-wrap items-center justify-between gap-x-6 gap-y-4 py-8 text-sm text-muted-foreground"
        >
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-base font-semibold tracking-[-0.02em] text-foreground"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-6"
                />
                <span>{appName}</span>
            </Link>
            <nav class="flex gap-6" aria-label="Legal">
                <Link
                    href="/privacy"
                    class="transition-colors hover:text-foreground"
                    >Privacy</Link
                >
                <Link
                    href="/terms"
                    class="transition-colors hover:text-foreground">Terms</Link
                >
            </nav>
            <span>&copy; {year} {appName}</span>
        </div>
    </footer>
</div>
