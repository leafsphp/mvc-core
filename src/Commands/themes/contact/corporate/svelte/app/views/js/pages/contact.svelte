<script>
    import { Link, useForm } from "@inertiajs/svelte";

    const { sent = false, contactEmail = null } = $props();

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
    const year = new Date().getFullYear();

    const form = useForm({
        first_name: "",
        last_name: "",
        email: "",
        job_title: "",
        company: "",
        message: "",
    });

    // validation can hand back one message or a list of them per field
    const firstError = (field) => {
        const error = $form.errors[field];
        const message = Array.isArray(error) ? error[0] : error;

        // messages name the field as it is written in the form: "First_name" reads better as "First name"
        return message ? message.replaceAll("_", " ") : null;
    };

    const submit = (e) => {
        e.preventDefault();

        $form.post("/contact");
    };

    // The look of the form controls. The colours come from the app theme in app/views/css/app.css.
    const control =
        "w-full rounded-md border border-input bg-card px-3 text-[15px] transition-colors hover:border-muted-foreground focus-visible:border-primary focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-primary/10 aria-invalid:border-destructive dark:bg-white/[0.04] dark:focus-visible:outline-primary/[0.14]";
    const input = `${control} h-[46px]`;
    const textarea = `${control} min-h-[140px] resize-y py-3`;
    const label = "flex items-baseline justify-between gap-2 text-sm font-medium";
    const errorText = "text-[13px] text-destructive";
    const hint = "text-[13px] text-muted-foreground";
</script>

<svelte:head>
    <title>Contact - {appName}</title>
</svelte:head>

<div class="bg-sidebar leading-[1.6] text-foreground">
    <div class="mx-auto flex min-h-svh max-w-[1040px] flex-col px-6">
        <header class="flex items-center justify-between gap-4 py-6">
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-tight"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-8"
                />
                <span>{appName}</span>
            </Link>
        </header>

        <main
            class="grid flex-1 content-center gap-4 pb-16 pt-6 min-[900px]:grid-cols-[5fr_6fr]"
        >
            <section
                class="flex flex-col justify-between gap-12 rounded-xl bg-primary/10 p-7 dark:bg-primary/[0.14] sm:p-10"
            >
                <div>
                    <h1
                        class="text-5xl font-semibold leading-[1.1] sm:text-[64px] sm:leading-[1.1]"
                    >
                        Talk to our team
                    </h1>
                    <p class="mt-4 max-w-sm text-lg text-muted-foreground">
                        Tell us about your company and what you need, and the right
                        person will write back.
                    </p>
                </div>

                {#if contactEmail}
                    <p>
                        <span class="block text-sm font-medium text-link"
                            >Or write to us directly</span
                        >
                        <a
                            href={`mailto:${contactEmail}`}
                            class="group mt-1.5 inline-flex items-center gap-2 font-display text-[22px] font-semibold tracking-[-0.01em] [overflow-wrap:anywhere]"
                        >
                            {contactEmail}
                            <svg
                                class="shrink-0 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5"
                                width="20"
                                height="20"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M7 17 17 7"></path>
                                <path d="M8 7h9v9"></path>
                            </svg>
                        </a>
                    </p>
                {/if}
            </section>

            <section
                class="rounded-xl border border-input bg-card p-7 dark:bg-white/[0.04] sm:p-9 {sent
                    ? 'grid content-center'
                    : ''}"
            >
                {#if sent}
                    <div class="py-5 text-center" role="status">
                        <span
                            class="inline-flex size-14 items-center justify-center rounded-full bg-success/10 text-success dark:bg-success/[0.12]"
                        >
                            <svg
                                width="26"
                                height="26"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                        </span>
                        <h2 class="mt-5 text-[28px] font-semibold leading-[1.1]">
                            Message sent
                        </h2>
                        <p class="mx-auto mb-6 mt-2 max-w-[22rem] text-muted-foreground">
                            Thanks for writing. We will reply to the email
                            address you gave us.
                        </p>
                        <Link
                            href="/contact"
                            class="inline-flex h-[46px] items-center justify-center rounded-md border border-input px-[22px] text-[15px] font-semibold transition-colors hover:bg-primary/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link dark:hover:bg-primary/[0.14]"
                        >
                            Send another message
                        </Link>
                    </div>
                {:else}
                    <form onsubmit={submit} class="grid gap-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                                <div class="grid content-start gap-2">
                                    <label for="first_name" class={label}>First name</label>
                                    <input
                                        id="first_name"
                                        name="first_name"
                                        autocomplete="given-name"
                                        placeholder="Ada"
                                        required
                                        aria-invalid={firstError("first_name") ? "true" : undefined}
                                        aria-describedby={firstError("first_name") ? "first_name-error" : undefined}
                                        class={input}
                                        value={$form.first_name}
                                        oninput={(e) => ($form.first_name = e.target.value)}
                                    />
                                    {#if firstError("first_name")}
                                        <p class={errorText} id="first_name-error">
                                            {firstError("first_name")}
                                        </p>
                                    {/if}
                                </div>

                                <div class="grid content-start gap-2">
                                    <label for="last_name" class={label}>Last name</label>
                                    <input
                                        id="last_name"
                                        name="last_name"
                                        autocomplete="family-name"
                                        placeholder="Mensah"
                                        required
                                        aria-invalid={firstError("last_name") ? "true" : undefined}
                                        aria-describedby={firstError("last_name") ? "last_name-error" : undefined}
                                        class={input}
                                        value={$form.last_name}
                                        oninput={(e) => ($form.last_name = e.target.value)}
                                    />
                                    {#if firstError("last_name")}
                                        <p class={errorText} id="last_name-error">
                                            {firstError("last_name")}
                                        </p>
                                    {/if}
                                </div>
                        </div>

                        <div class="grid content-start gap-2">
                            <label for="email" class={label}>Work email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                placeholder="ada@example.com"
                                required
                                aria-invalid={firstError("email") ? "true" : undefined}
                                aria-describedby={firstError("email") ? "email-error" : undefined}
                                class={input}
                                value={$form.email}
                                oninput={(e) => ($form.email = e.target.value)}
                            />
                            {#if firstError("email")}
                                <p class={errorText} id="email-error">
                                    {firstError("email")}
                                </p>
                            {/if}
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                                <div class="grid content-start gap-2">
                                    <label for="job_title" class={label}>
                                        Job title
                                        <span class="text-[13px] font-normal text-muted-foreground">Optional</span>
                                    </label>
                                    <input
                                        id="job_title"
                                        name="job_title"
                                        autocomplete="organization-title"
                                        placeholder="Head of Engineering"
                                        aria-invalid={firstError("job_title") ? "true" : undefined}
                                        aria-describedby={firstError("job_title") ? "job_title-error" : undefined}
                                        class={input}
                                        value={$form.job_title}
                                        oninput={(e) => ($form.job_title = e.target.value)}
                                    />
                                    {#if firstError("job_title")}
                                        <p class={errorText} id="job_title-error">
                                            {firstError("job_title")}
                                        </p>
                                    {/if}
                                </div>

                                <div class="grid content-start gap-2">
                                    <label for="company" class={label}>Company</label>
                                    <input
                                        id="company"
                                        name="company"
                                        autocomplete="organization"
                                        placeholder="Example Ltd"
                                        required
                                        aria-invalid={firstError("company") ? "true" : undefined}
                                        aria-describedby={firstError("company") ? "company-error" : undefined}
                                        class={input}
                                        value={$form.company}
                                        oninput={(e) => ($form.company = e.target.value)}
                                    />
                                    {#if firstError("company")}
                                        <p class={errorText} id="company-error">
                                            {firstError("company")}
                                        </p>
                                    {/if}
                                </div>
                        </div>

                        <div class="grid content-start gap-2">
                            <label for="message" class={label}>How can we help?</label>
                            <textarea
                                id="message"
                                name="message"
                                placeholder="Tell us what you are working on and what you need."
                                required
                                aria-invalid={firstError("message") ? "true" : undefined}
                                aria-describedby={firstError("message") ? "message-error" : undefined}
                                class={textarea}
                                value={$form.message}
                                oninput={(e) => ($form.message = e.target.value)}
                            ></textarea>
                            {#if firstError("message")}
                                <p class={errorText} id="message-error">
                                    {firstError("message")}
                                </p>
                            {:else}
                                <p class={hint}>At least 10 characters.</p>
                            {/if}
                        </div>

                        <div
                            class="flex flex-wrap items-center justify-between gap-4 pt-1"
                        >
                            <p class={hint}>We reply to the email you give us.</p>
                            <button
                                type="submit"
                                disabled={$form.processing}
                                class="inline-flex h-[46px] cursor-pointer items-center justify-center rounded-md bg-primary px-[22px] text-[15px] font-semibold text-primary-foreground transition-colors hover:bg-[#d4652e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link disabled:pointer-events-none disabled:opacity-50"
                            >
                                Send message
                            </button>
                        </div>
                    </form>
                {/if}
            </section>
        </main>

        <footer
            class="border-t border-input py-6 text-sm text-muted-foreground"
        >
            &copy; {year}
            {appName}
        </footer>
    </div>
</div>
