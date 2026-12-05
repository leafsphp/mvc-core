import { Head, Link } from "@inertiajs/react";

import AccountMenu from "@/components/layout/account-menu";
import BottomNav from "@/components/layout/bottom-nav";
import Sidebar from "@/components/layout/sidebar";
import Topbar from "@/components/layout/topbar";

// 'sidebar' puts the menu down the left side. 'header' puts it in a bar across the top.
// A page picks one with <Layout variant="header" title="...">.
// To add a page to the menu, add it to the list in components/layout/links.js.
export default function AppLayout({ variant = "sidebar", title, children }) {
    return (
        <div className="min-h-svh bg-sidebar">
            <Head title={title} />

            {variant === "header" ? (
                <>
                    <Topbar />

                    <main className="mx-auto w-full max-w-7xl px-4 pb-24 pt-8 sm:px-6 md:pb-16">
                        <h1 className="sr-only">{title}</h1>

                        {children}
                    </main>
                </>
            ) : (
                <>
                    <Sidebar />

                    <div className="lg:pl-60">
                        <main className="mx-auto w-full max-w-6xl px-4 pb-24 pt-6 sm:px-8 lg:pb-12 lg:pt-10">
                            <div className="mb-8 flex items-center justify-between gap-4">
                                <div className="flex min-w-0 items-center gap-3">
                                    <Link
                                        href="/dashboard"
                                        className="shrink-0 lg:hidden"
                                        aria-label="Dashboard"
                                    >
                                        <img
                                            src="https://leafphp.dev/logo-circle.png"
                                            alt=""
                                            className="size-9"
                                        />
                                    </Link>
                                    <h1 className="truncate text-3xl font-semibold lg:text-4xl">
                                        {title}
                                    </h1>
                                </div>

                                <AccountMenu withName />
                            </div>

                            {children}
                        </main>
                    </div>
                </>
            )}

            {/* Phones get the menu as a bar along the bottom, whichever variant is in use */}
            <BottomNav variant={variant} />
        </div>
    );
}
