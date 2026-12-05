import { Head, Link, usePage } from "@inertiajs/react";

const pages = [
    { href: "/privacy", label: "Privacy" },
    { href: "/terms", label: "Terms" },
];

// 1 becomes 01, the way the contents list and the section headings are numbered
const number = (index) => String(index + 1).padStart(2, "0");

// The legal pages are plain on purpose: black, white and grey, set like a document.
// The colours are written out here instead of coming from the app theme.
// Change the values in this file to restyle the pages.
export default function LegalLayout({
    appName = "Leaf MVC",
    title,
    lead,
    updated,
    sections = [],
}) {
    const currentPath = usePage().url.split(/[?#]/)[0];

    return (
        <div className="min-h-svh bg-white leading-[1.75] text-[#111111] dark:bg-[#0f0f0f] dark:text-[#ededed]">
            <Head title={title} />

            <div className="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
                <header className="flex items-center justify-between gap-4 border-b border-[#e7e7e7] py-6 dark:border-[#272727]">
                    <Link
                        href="/"
                        className="flex items-center gap-2.5 font-display text-lg font-semibold tracking-[-0.02em]"
                    >
                        <img
                            src="https://leafphp.dev/logo-circle.png"
                            alt=""
                            className="size-7"
                        />
                        <span>{appName}</span>
                    </Link>

                    <nav
                        className="flex gap-5 text-sm"
                        aria-label="Legal pages"
                    >
                        {pages.map((page) => (
                            <Link
                                key={page.href}
                                href={page.href}
                                aria-current={
                                    currentPath === page.href
                                        ? "page"
                                        : undefined
                                }
                                className="border-b border-transparent py-1 text-[#6b6b6b] transition-colors hover:text-[#111111] aria-[current=page]:border-[#111111] aria-[current=page]:text-[#111111] dark:text-[#9b9b9b] dark:hover:text-[#ededed] dark:aria-[current=page]:border-[#ededed] dark:aria-[current=page]:text-[#ededed]"
                            >
                                {page.label}
                            </Link>
                        ))}
                    </nav>
                </header>

                <main className="flex-1 pb-24 pt-16">
                    <p className="text-sm text-[#6b6b6b] dark:text-[#9b9b9b]">
                        Last updated {updated}
                    </p>
                    <h1 className="mt-2.5 text-[44px] font-semibold leading-[1.15] tracking-[-0.02em] sm:text-[56px]">
                        {title}
                    </h1>
                    <p className="mt-5 text-[19px] leading-[1.6] text-[#6b6b6b] dark:text-[#9b9b9b]">
                        {lead}
                    </p>

                    <nav
                        className="mt-12 border-y border-[#e7e7e7] py-6 dark:border-[#272727]"
                        aria-label="On this page"
                    >
                        <ol className="grid gap-x-8 gap-y-1.5 text-[15px] sm:grid-cols-2">
                            {sections.map((section, index) => (
                                <li key={section.id}>
                                    <a
                                        href={`#${section.id}`}
                                        className="flex gap-3 text-[#6b6b6b] transition-colors hover:text-[#111111] dark:text-[#9b9b9b] dark:hover:text-[#ededed]"
                                    >
                                        <span
                                            className="tabular-nums"
                                            aria-hidden="true"
                                        >
                                            {number(index)}
                                        </span>
                                        {section.title}
                                    </a>
                                </li>
                            ))}
                        </ol>
                    </nav>

                    <div className="mt-14 grid gap-12">
                        {sections.map((section, index) => (
                            <section
                                key={section.id}
                                id={section.id}
                                className="scroll-mt-6"
                            >
                                <h2 className="flex gap-3.5 text-2xl font-semibold leading-[1.15] tracking-[-0.02em]">
                                    <span
                                        className="font-normal tabular-nums text-[#6b6b6b] dark:text-[#9b9b9b]"
                                        aria-hidden="true"
                                    >
                                        {number(index)}
                                    </span>
                                    {section.title}
                                </h2>

                                {/* A section you still need to write. Remove todo: true from the section once you have. */}
                                {section.todo ? (
                                    <div className="mt-3.5 rounded-lg border border-dashed border-[#6b6b6b] bg-[#fafafa] px-[18px] py-4 dark:border-[#9b9b9b] dark:bg-[#161616]">
                                        <strong className="block text-xs font-semibold uppercase tracking-[0.06em] text-[#6b6b6b] dark:text-[#9b9b9b]">
                                            To write
                                        </strong>
                                        <p className="mt-1.5">{section.text}</p>
                                    </div>
                                ) : (
                                    <p className="mt-3 text-[17px] [&_a]:underline [&_a]:underline-offset-[3px]">
                                        {section.text}
                                    </p>
                                )}
                            </section>
                        ))}
                    </div>
                </main>

                <footer className="flex flex-wrap justify-between gap-x-6 gap-y-2 border-t border-[#e7e7e7] py-6 text-sm text-[#6b6b6b] dark:border-[#272727] dark:text-[#9b9b9b]">
                    <span>
                        &copy; {new Date().getFullYear()} {appName}
                    </span>
                    <nav className="flex gap-5" aria-label="Legal">
                        <Link
                            href="/privacy"
                            className="transition-colors hover:text-[#111111] dark:hover:text-[#ededed]"
                        >
                            Privacy
                        </Link>
                        <Link
                            href="/terms"
                            className="transition-colors hover:text-[#111111] dark:hover:text-[#ededed]"
                        >
                            Terms
                        </Link>
                    </nav>
                </footer>
            </div>
        </div>
    );
}
