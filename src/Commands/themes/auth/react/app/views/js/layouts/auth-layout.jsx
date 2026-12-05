import { Head, Link } from "@inertiajs/react";
import { BookOpen } from "lucide-react";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

export default function AuthLayout({ title, heading, description, children }) {
    return (
        <div className="grid min-h-svh lg:grid-cols-[minmax(0,36rem)_1fr]">
            <Head title={title} />

            <main className="flex flex-col px-6 py-6 sm:px-10 lg:border-r">
                <Link
                    href="/"
                    className="inline-flex items-center gap-2.5 self-start"
                >
                    <img
                        src="https://leafphp.dev/logo-circle.png"
                        alt=""
                        className="size-7"
                    />
                    <span className="font-display text-lg font-semibold tracking-tight">
                        {appName}
                    </span>
                </Link>

                <div className="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-12">
                    <h1 className="text-3xl font-semibold">{heading}</h1>
                    <p className="mt-2 text-sm text-muted-foreground">
                        {description}
                    </p>

                    <div className="mt-8">{children}</div>
                </div>
            </main>

            {/* The side panel. Put your own message, artwork or a customer quote here. */}
            <aside className="hidden flex-col bg-sidebar px-10 py-6 lg:flex">
                <div className="flex justify-end">
                    <a
                        href="https://leafphp.dev/docs/auth/"
                        target="_blank"
                        rel="noreferrer"
                        className="inline-flex h-8 items-center gap-2 rounded-md border bg-background px-3 text-[13px] font-medium text-muted-foreground transition-colors hover:text-foreground"
                    >
                        <BookOpen className="size-3.5" />
                        Documentation
                    </a>
                </div>

                <div className="flex flex-1 items-center justify-center">
                    <div className="max-w-lg">
                        <p className="font-display text-3xl font-medium leading-snug tracking-tight text-balance">
                            Your sign-in and sign-up pages are wired to Leaf
                            Auth.
                        </p>
                        <p className="mt-5 text-sm text-muted-foreground">
                            This panel is yours to fill. Edit it in{" "}
                            <code className="whitespace-nowrap rounded-sm border bg-background px-1.5 py-0.5 font-mono text-xs text-foreground">
                                app/views/js/layouts/auth-layout.jsx
                            </code>
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    );
}
