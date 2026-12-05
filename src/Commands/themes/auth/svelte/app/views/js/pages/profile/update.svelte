<script>
    import { page, useForm } from "@inertiajs/svelte";

    import Layout from "@/layouts/app-layout.svelte";
    import Label from "@/components/form/label.svelte";
    import Input from "@/components/form/input.svelte";
    import Button from "@/components/form/button.svelte";
    import InputError from "@/components/form/input-error.svelte";
    import HeadingSmall from "@/components/shared/heading-small.svelte";

    const user = $page.props.auth.user;

    const form = useForm({
        name: user.name,
        email: user.email,
    });

    const submit = (e) => {
        e.preventDefault();

        $form.patch("/settings/profile", {
            preserveScroll: true,
        });
    };
</script>

<svelte:head>
    <title>Profile settings</title>
</svelte:head>

<Layout
    breadcrumbs={[
        {
            title: "Profile settings",
            href: "/settings/profile",
        },
    ]}
>
    <div class="space-y-6 p-4 md:p-6">
        <HeadingSmall
            title="Update profile"
            description="Update your account information."
        />

        <form onsubmit={submit} class="grid max-w-xl gap-5">
            <div class="grid gap-2">
                <Label for="name">Name</Label>

                <Input
                    id="name"
                    value={$form.name}
                    oninput={(e) => ($form.name = e.target.value)}
                    required
                    autocomplete="name"
                />

                <InputError message={$form.errors.name} />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email</Label>

                <Input
                    id="email"
                    type="email"
                    value={$form.email}
                    oninput={(e) => ($form.email = e.target.value)}
                    required
                    autocomplete="email"
                />

                <InputError message={$form.errors.email} />
            </div>

            <div class="flex items-center gap-4">
                <Button disabled={$form.processing}>Update account</Button>
            </div>
        </form>
    </div>
</Layout>
