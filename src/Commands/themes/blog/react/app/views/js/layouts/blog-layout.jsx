import { Head, Link } from "@inertiajs/react";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

const months = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

// Turns the date in a post's frontmatter (2026-01-31) into 31 January 2026
export function formatDate(date) {
    const parts = /^(\d{4})-(\d{1,2})-(\d{1,2})/.exec(date ?? "");

    if (!parts) return date;

    return `${Number(parts[3])} ${months[Number(parts[2]) - 1]} ${parts[1]}`;
}

// The blog's colours come from the app theme in app/views/css/app.css.
// Change them there to restyle the blog along with the rest of the app.
export default function BlogLayout({ title = "Blog", description, children }) {
    return (
        <div className="min-h-svh bg-sidebar leading-[1.7] text-foreground">
            <Head title={title}>
                {description && (
                    <meta
                        head-key="description"
                        name="description"
                        content={description}
                    />
                )}
            </Head>

            <div className="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
                <header className="flex items-center justify-between gap-4 py-6">
                    <Link
                        href="/"
                        className="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]"
                    >
                        <img
                            src="https://leafphp.dev/logo-circle.png"
                            alt=""
                            className="size-8"
                        />
                        <span>{appName}</span>
                    </Link>
                    <nav aria-label="Main">
                        <Link
                            href="/blog"
                            className="inline-flex h-9 items-center rounded-[10px] px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-primary/10 hover:text-foreground dark:hover:bg-primary/[0.14]"
                        >
                            Blog
                        </Link>
                    </nav>
                </header>

                <main className="flex-1 pb-[72px] pt-10">{children}</main>

                <footer className="border-t border-input py-6 text-sm text-muted-foreground dark:border-border">
                    &copy; {new Date().getFullYear()} {appName}
                </footer>
            </div>
        </div>
    );
}
