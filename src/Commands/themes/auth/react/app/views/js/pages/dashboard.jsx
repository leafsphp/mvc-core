import Layout from "@/layouts/app-layout";
import { Head, usePage } from "@inertiajs/react";

export default function Dashboard() {
    const { auth } = usePage().props;

    return (
        <Layout
            variant="sidebar"
            breadcrumbs={[
                {
                    title: "Dashboard",
                    href: "/dashboard",
                },
            ]}
        >
            <Head title="Dashboard" />

            <div className="p-4 md:p-6">
                <div className="rounded-lg border bg-card p-6">
                    <h1 className="text-xl font-semibold">
                        Welcome{auth?.user?.name ? `, ${auth.user.name}` : ""}
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        You're signed in.
                    </p>
                </div>
            </div>
        </Layout>
    );
}
