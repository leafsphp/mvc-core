<script>
    import { Link, page } from "@inertiajs/svelte";

    const { appName, title, lead, updated, sections = [] } = $props();

    const year = new Date().getFullYear();
    const currentPath = $derived(($page.url || "/").split(/[?#]/)[0]);

    const pages = [
        { href: "/privacy", label: "Privacy" },
        { href: "/terms", label: "Terms" },
    ];

    // 1 becomes "01", the way the contents list and the headings are numbered
    const number = (index) => String(index + 1).padStart(2, "0");

    // The legal pages are plain on purpose: black, white and grey, set like a document.
    // They do not use the app theme. Change the values here to restyle them.
    const text = "text-[#111111] dark:text-[#ededed]";
    const muted = "text-[#6b6b6b] dark:text-[#9b9b9b]";
    const line = "border-[#e7e7e7] dark:border-[#272727]";
    const quietLink = `${muted} transition-colors hover:text-[#111111] dark:hover:text-[#ededed]`;
</script>

<svelte:head>
    <title>{title} - {appName}</title>
</svelte:head>

<div class="bg-white leading-[1.75] dark:bg-[#0f0f0f] {text}">
    <div class="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
        <header
            class="flex items-center justify-between gap-4 border-b py-6 {line}"
        >
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-lg font-semibold tracking-tight"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-7"
                />
                <span>{appName}</span>
            </Link>

            <nav class="flex gap-5 text-sm" aria-label="Legal pages">
                {#each pages as item (item.href)}
                    <Link
                        href={item.href}
                        aria-current={currentPath === item.href
                            ? "page"
                            : undefined}
                        class="border-b py-1 transition-colors {currentPath ===
                        item.href
                            ? `border-[#111111] dark:border-[#ededed] ${text}`
                            : `border-transparent ${quietLink}`}"
                    >
                        {item.label}
                    </Link>
                {/each}
            </nav>
        </header>

        <main class="flex-1 pb-24 pt-16">
            <p class="text-sm {muted}">Last updated {updated}</p>
            <h1
                class="mt-2.5 text-[44px] font-semibold leading-[1.15] sm:text-[56px]"
            >
                {title}
            </h1>
            <p class="mt-5 text-[19px] leading-[1.6] {muted}">{lead}</p>

            <nav class="mt-12 border-y py-6 {line}" aria-label="On this page">
                <ol class="grid gap-x-8 gap-y-1.5 text-[15px] sm:grid-cols-2">
                    {#each sections as section, index (section.id)}
                        <li>
                            <a href={`#${section.id}`} class="flex gap-3 {quietLink}">
                                <span class="tabular-nums">{number(index)}</span>
                                {section.title}
                            </a>
                        </li>
                    {/each}
                </ol>
            </nav>

            <div class="mt-14 grid gap-12">
                {#each sections as section, index (section.id)}
                    <section id={section.id} class="scroll-mt-6">
                        <h2
                            class="flex gap-3.5 text-2xl font-semibold leading-[1.15]"
                        >
                            <span class="font-normal tabular-nums {muted}"
                                >{number(index)}</span
                            >
                            {section.title}
                        </h2>

                        {#if section.todo}
                            <!-- A section you still need to write. Remove `todo: true` from the section once you have. -->
                            <div
                                class="mt-3.5 rounded-[8px] border border-dashed border-[#6b6b6b] bg-[#fafafa] px-[18px] py-4 dark:border-[#9b9b9b] dark:bg-[#161616]"
                            >
                                <strong
                                    class="block text-xs font-semibold uppercase tracking-[0.06em] {muted}"
                                    >To write</strong
                                >
                                <p class="mt-1.5 text-base">{section.text}</p>
                            </div>
                        {:else}
                            <p
                                class="mt-3 text-[17px] [&_a]:underline [&_a]:underline-offset-[3px]"
                            >
                                {@html section.text}
                            </p>
                        {/if}
                    </section>
                {/each}
            </div>
        </main>

        <footer
            class="flex flex-wrap justify-between gap-x-6 gap-y-2 border-t py-6 text-sm {line} {muted}"
        >
            <span>&copy; {year} {appName}</span>
            <nav class="flex gap-5" aria-label="Legal">
                <Link
                    href="/privacy"
                    class="transition-colors hover:text-[#111111] dark:hover:text-[#ededed]"
                    >Privacy</Link
                >
                <Link
                    href="/terms"
                    class="transition-colors hover:text-[#111111] dark:hover:text-[#ededed]"
                    >Terms</Link
                >
            </nav>
        </footer>
    </div>
</div>
