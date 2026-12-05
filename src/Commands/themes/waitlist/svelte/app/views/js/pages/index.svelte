<script>
    import WaitlistForm from "@/components/waitlist/form.svelte";

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
    const year = new Date().getFullYear();

    // What happens after someone joins. Change the wording to fit your launch.
    const steps = [
        {
            title: "Join the list",
            text: "Leave your email. That is all we ask for.",
        },
        {
            title: "Get your invite",
            text: "We email you a personal link when your spot opens.",
        },
        {
            title: "Come on in",
            text: "The link lets you past this page and into the app.",
        },
    ];
</script>

<svelte:head>
    <title>Join the waitlist - {appName}</title>
</svelte:head>

<div class="bg-sidebar">
    <div class="mx-auto flex min-h-svh w-full max-w-5xl flex-col px-4 sm:px-6">
        <header class="flex items-center justify-between gap-4 py-6">
            <a href="/" class="flex items-center gap-2.5">
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-8"
                />
                <span class="font-display text-xl font-semibold tracking-tight"
                    >{appName}</span
                >
            </a>

            <a
                href="/auth/login"
                class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground"
            >
                Log in
            </a>
        </header>

        <main class="flex flex-1 flex-col justify-center py-12 sm:py-20">
            <section class="mx-auto max-w-2xl text-center">
                <p
                    class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-3 py-1 text-sm font-medium text-link"
                >
                    <span class="size-1.5 rounded-full bg-primary"></span>
                    Opening soon
                </p>

                <h1 class="mt-6 text-5xl font-semibold sm:text-6xl">
                    Be first through the door.
                </h1>
                <p class="mx-auto mt-5 max-w-lg text-lg text-muted-foreground">
                    {appName} is almost ready. Leave your email and we will send
                    your invite the moment it opens.
                </p>

                <div class="mx-auto mt-10 max-w-md">
                    <WaitlistForm />
                </div>
            </section>

            <ol class="mt-16 grid gap-4 sm:mt-24 sm:grid-cols-3">
                {#each steps as step, index (step.title)}
                    <li class="rounded-xl border bg-card p-6 dark:bg-white/[0.04]">
                        <span
                            class="flex size-8 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-link"
                            aria-hidden="true">{index + 1}</span
                        >
                        <h2
                            class="mt-5 font-sans text-base font-semibold tracking-normal"
                        >
                            {step.title}
                        </h2>
                        <p class="mt-1 text-sm text-muted-foreground">
                            {step.text}
                        </p>
                    </li>
                {/each}
            </ol>
        </main>

        <footer class="py-6 text-center text-sm text-muted-foreground">
            &copy; {year}
            {appName}
        </footer>
    </div>
</div>
