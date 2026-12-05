<script>
    import { Link } from "@inertiajs/svelte";
    import { BookOpen } from "lucide-svelte";

    const { title, heading, description, children } = $props();

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
</script>

<svelte:head>
    <title>{title}</title>
</svelte:head>

<div class="grid min-h-svh lg:grid-cols-[minmax(0,36rem)_1fr]">
    <main class="flex flex-col px-6 py-6 sm:px-10 lg:border-r">
        <Link href="/" class="inline-flex items-center gap-2.5 self-start">
            <img
                src="https://leafphp.dev/logo-circle.png"
                alt=""
                class="size-7"
            />
            <span class="font-display text-lg font-semibold tracking-tight"
                >{appName}</span
            >
        </Link>

        <div
            class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-12"
        >
            <h1 class="text-3xl font-semibold">{heading}</h1>
            <p class="mt-2 text-sm text-muted-foreground">{description}</p>

            <div class="mt-8">
                {@render children()}
            </div>
        </div>
    </main>

    <!-- The side panel. Put your own message, artwork or a customer quote here. -->
    <aside class="hidden flex-col bg-sidebar px-10 py-6 lg:flex">
        <div class="flex justify-end">
            <a
                href="https://leafphp.dev/docs/auth/"
                target="_blank"
                rel="noreferrer"
                class="inline-flex h-8 items-center gap-2 rounded-md border bg-background px-3 text-[13px] font-medium text-muted-foreground transition-colors hover:text-foreground"
            >
                <BookOpen class="size-3.5" />
                Documentation
            </a>
        </div>

        <div class="flex flex-1 items-center justify-center">
            <div class="max-w-lg">
                <p
                    class="font-display text-3xl font-medium leading-snug tracking-tight text-balance"
                >
                    Your sign-in and sign-up pages are wired to Leaf Auth.
                </p>
                <p class="mt-5 text-sm text-muted-foreground">
                    This panel is yours to fill. Edit it in
                    <code
                        class="whitespace-nowrap rounded-sm border bg-background px-1.5 py-0.5 font-mono text-xs text-foreground"
                        >app/views/js/layouts/auth-layout.svelte</code
                    >
                </p>
            </div>
        </div>
    </aside>
</div>
