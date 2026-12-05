import { Head, useForm } from "@inertiajs/react";

import Layout from "@/layouts/app-layout";
import HeadingSmall from "@/components/shared/heading-small";
import InputError from "@/components/form/input-error";
import Button from "@/components/form/button";
import Input from "@/components/form/input";
import Label from "@/components/form/label";

export default function Profile({ name, email }) {
    const { data, setData, patch, errors, processing } = useForm({
        name: name ?? "",
        email: email ?? "",
    });

    const submit = (e) => {
        e.preventDefault();

        patch("/settings/profile");
    };

    return (
        <Layout
            breadcrumbs={[
                {
                    title: "Profile settings",
                    href: "/settings/profile",
                },
            ]}
        >
            <Head title="Profile settings" />

            <div className="space-y-6 p-4 md:p-6">
                <HeadingSmall
                    title="Update profile"
                    description="Update your account information."
                />

                <form onSubmit={submit} className="grid max-w-xl gap-5">
                    <div className="grid gap-2">
                        <Label htmlFor="name">Name</Label>

                        <Input
                            id="name"
                            value={data.name}
                            onChange={(e) => setData("name", e.target.value)}
                            required
                            autoComplete="name"
                        />

                        <InputError message={errors.name} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="email">Email</Label>

                        <Input
                            id="email"
                            type="email"
                            value={data.email}
                            onChange={(e) => setData("email", e.target.value)}
                            required
                            autoComplete="email"
                        />

                        <InputError message={errors.email} />
                    </div>

                    <div className="flex items-center gap-4">
                        <Button disabled={processing}>Update account</Button>
                    </div>
                </form>
            </div>
        </Layout>
    );
}
