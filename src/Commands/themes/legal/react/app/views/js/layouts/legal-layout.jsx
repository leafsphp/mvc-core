import { Head, Link, usePage } from "@inertiajs/react";

const pages = [
    { href: "/privacy", label: "Privacy" },
    { href: "/terms", label: "Terms" },
];

const wrap = "mx-auto w-full max-w-6xl px-4 sm:px-6";

// The legal pages are set to look like the landing page: the same bar, colours and footer.
// The colours come from the app theme in app/views/css/app.css.
// Change them there to restyle these pages along with the rest of the app.
export default function LegalLayout({
    appName = "Leaf MVC",
    title,
    lead,
    updated,
    sections = [],
}) {
    const currentPath = usePage().url.split(/[?#]/)[0];

    return (
        <div className="min-h-svh bg-background leading-[1.75] text-foreground">
            <Head title={title} />

            <header className="sticky top-0 z-10 border-b border-border bg-background/85 backdrop-blur-md">
                <div
                    className={`${wrap} flex h-16 items-center gap-3 sm:gap-8`}
                >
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

                    <nav className="flex gap-1" aria-label="Legal pages">
                        {pages.map((page) => (
                            <Link
                                key={page.href}
                                href={page.href}
                                aria-current={
                                    currentPath === page.href
                                        ? "page"
                                        : undefined
                                }
                                className="inline-flex h-9 items-center rounded-[10px] px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground aria-[current=page]:text-foreground"
                            >
                                {page.label}
                            </Link>
                        ))}
                    </nav>

                    <Link
                        href="/"
                        className="ml-auto hidden h-9 items-center whitespace-nowrap rounded-[10px] bg-foreground px-4 text-sm font-semibold text-background transition-opacity hover:opacity-85 sm:inline-flex"
                    >
                        Back to home
                    </Link>
                </div>
            </header>

            <div className="border-b border-border pb-16 pt-10">
                <div className={wrap}>
                    <p className="flex gap-2.5 text-[15px] text-muted-foreground">
                        <span>Legal</span>
                        <span className="opacity-50" aria-hidden="true">
                            /
                        </span>
                        <span>{title}</span>
                    </p>
                    <h1 className="mt-6 text-[40px] font-medium leading-[1.15] tracking-[-0.02em] sm:text-[56px]">
                        {title}
                    </h1>
                </div>
            </div>

            <main className="pb-28 pt-16">
                <div className={wrap}>
                    <p className="inline-flex h-10 items-center rounded-[10px] border border-border px-4 text-[15px]">
                        Last updated {updated}
                    </p>

                    <div className="max-w-4xl">
                        <p className="mt-8 text-lg">{lead}</p>

                        <div>
                            {sections.map((section) => (
                                <section
                                    key={section.id}
                                    id={section.id}
                                    className="mt-12 scroll-mt-[88px]"
                                >
                                    <h2 className="text-[26px] font-medium leading-[1.15] tracking-[-0.02em]">
                                        {section.title}
                                    </h2>

                                    {/* A section you still need to write. Remove todo: true from the section once you have. */}
                                    {section.todo ? (
                                        <div className="mt-3.5 rounded-[10px] border border-dashed border-muted-foreground px-[18px] py-4">
                                            <strong className="block text-xs font-semibold uppercase tracking-[0.06em] text-muted-foreground">
                                                To write
                                            </strong>
                                            <p className="mt-1.5">
                                                {section.text}
                                            </p>
                                        </div>
                                    ) : (
                                        <p className="mt-3 text-[17px] text-muted-foreground [&_a]:text-link [&_a]:underline [&_a]:underline-offset-[3px]">
                                            {section.text}
                                        </p>
                                    )}
                                </section>
                            ))}
                        </div>
                    </div>
                </div>
            </main>

            <footer className="border-t border-border">
                <div
                    className={`${wrap} flex flex-wrap items-center justify-between gap-x-6 gap-y-4 py-8 text-sm text-muted-foreground`}
                >
                    <Link
                        href="/"
                        className="flex items-center gap-2.5 font-display text-base font-semibold tracking-[-0.02em] text-foreground"
                    >
                        <img
                            src="https://leafphp.dev/logo-circle.png"
                            alt=""
                            className="size-6"
                        />
                        <span>{appName}</span>
                    </Link>
                    <nav className="flex gap-6" aria-label="Legal">
                        <Link
                            href="/privacy"
                            className="transition-colors hover:text-foreground"
                        >
                            Privacy
                        </Link>
                        <Link
                            href="/terms"
                            className="transition-colors hover:text-foreground"
                        >
                            Terms
                        </Link>
                    </nav>
                    <span>
                        &copy; {new Date().getFullYear()} {appName}
                    </span>
                </div>
            </footer>
        </div>
    );
}
