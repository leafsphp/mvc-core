<script>
    import { Link, page, useForm } from "@inertiajs/svelte";
    import { Check } from "lucide-svelte";

    import Button from "@/components/form/button.svelte";
    import InputError from "@/components/form/input-error.svelte";
    import Input from "@/components/form/input.svelte";
    import Label from "@/components/form/label.svelte";
    import Layout from "@/layouts/app-layout.svelte";

    const { saved = false } = $props();

    const user = $derived($page.props.auth.user);
    const initial = $derived((user?.name || "?").charAt(0).toUpperCase());

    const form = useForm({
        name: $page.props.auth.user.name,
        email: $page.props.auth.user.email,
    });

    const formatDate = (value) => {
        const date = new Date(String(value).replace(" ", "T"));

        if (isNaN(date)) {
            return value;
        }

        return date.toLocaleDateString("en-GB", {
            day: "numeric",
            month: "long",
            year: "numeric",
        });
    };

    const submit = (e) => {
        e.preventDefault();

        $form.patch("/settings/profile", {
            preserveScroll: true,
        });
    };
</script>

<Layout title="Profile settings">
    <div class="grid gap-4 *:min-w-0 lg:grid-cols-6">
        <!-- Who is signed in -->
        <div class="grid content-start gap-4 lg:col-span-2">
            <section
                class="rounded-xl bg-primary/10 p-6 sm:p-8"
                aria-label="Your account"
            >
                <span
                    class="flex size-20 items-center justify-center rounded-full bg-primary font-display text-4xl font-semibold text-primary-foreground"
                    aria-hidden="true">{initial}</span
                >

                <p
                    class="mt-8 truncate font-display text-2xl font-semibold tracking-tight"
                >
                    {user?.name}
                </p>
                <p class="truncate text-sm text-muted-foreground">
                    {user?.email}
                </p>

                {#if user?.created_at}
                    <p class="mt-6 text-sm text-muted-foreground">
                        Joined {formatDate(user.created_at)}
                    </p>
                {/if}
            </section>

            <section
                class="flex items-center justify-between gap-4 rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:px-8"
                aria-label="Session"
            >
                <p class="text-sm text-muted-foreground">Done for now?</p>
                <Link
                    as="button"
                    method="post"
                    href="/auth/logout"
                    class="inline-flex h-9 items-center rounded-md border border-input px-3 text-sm font-medium transition-colors hover:border-foreground/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                >
                    Log out
                </Link>
            </section>
        </div>

        <!-- The form -->
        <section
            class="flex flex-col rounded-xl border bg-card dark:bg-white/[0.04] lg:col-span-4"
            aria-labelledby="profile"
        >
            <div class="p-6 sm:p-8">
                <h2 id="profile" class="text-2xl font-semibold">Your details</h2>
                <p class="mt-1 text-sm text-muted-foreground">
                    Change the name and email on your account.
                </p>

                {#if saved}
                    <p
                        role="status"
                        class="mt-6 flex items-center gap-2.5 rounded-md bg-success/10 px-3.5 py-2.5 text-sm font-medium text-success"
                    >
                        <Check class="size-4 shrink-0" strokeWidth={2.5} />
                        Your profile was updated.
                    </p>
                {/if}
            </div>

            <form onsubmit={submit} class="flex flex-1 flex-col">
                <div class="grid gap-5 px-6 pb-8 sm:grid-cols-2 sm:px-8">
                    <div class="grid gap-2">
                        <Label for="name">Name</Label>
                        <Input
                            id="name"
                            placeholder="Ada Mensah"
                            name="name"
                            autocomplete="name"
                            required
                            aria-invalid={$form.errors.name || $form.errors.auth
                                ? "true"
                                : undefined}
                            value={$form.name}
                            oninput={(e) => ($form.name = e.target.value)}
                        />
                        <InputError
                            message={$form.errors.name || $form.errors.auth}
                        />
                    </div>

                    <div class="grid gap-2">
                        <Label for="email">Email</Label>
                        <Input
                            id="email"
                            placeholder="you@example.com"
                            type="email"
                            name="email"
                            autocomplete="email"
                            required
                            aria-invalid={$form.errors.email ? "true" : undefined}
                            value={$form.email}
                            oninput={(e) => ($form.email = e.target.value)}
                        />
                        <InputError message={$form.errors.email} />
                    </div>
                </div>

                <div
                    class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t px-6 py-4 sm:px-8"
                >
                    <p class="text-sm text-muted-foreground">
                        You sign in with this email.
                    </p>
                    <Button disabled={$form.processing}>Save changes</Button>
                </div>
            </form>
        </section>
    </div>
</Layout>
