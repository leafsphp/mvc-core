import { Link } from "@inertiajs/react";

// The link columns. Remove a link if your app does not have that page.
const columns = [
    {
        heading: "Product",
        links: [
            { href: "/#features", label: "Features" },
            { href: "/#customers", label: "Customers" },
            { href: "/pricing", label: "Pricing" },
        ],
    },
    {
        heading: "Resources",
        links: [
            { href: "/blog", label: "Blog" },
            { href: "/contact", label: "Contact" },
        ],
    },
    {
        heading: "Legal",
        links: [
            { href: "/privacy", label: "Privacy" },
            { href: "/terms", label: "Terms" },
        ],
    },
];

export default function Footer({ appName }) {
    return (
        <footer className="border-t">
            <div className="mx-auto w-full max-w-6xl px-4 sm:px-6">
                <p className="border-b py-6 text-center text-sm text-muted-foreground">
                    <span className="font-medium text-foreground">
                        Add a line that builds trust.
                    </span>{" "}
                    Say where data is kept or who stands behind the product.{" "}
                    <Link
                        href="/privacy"
                        className="font-medium text-link underline-offset-4 hover:underline"
                    >
                        Privacy
                    </Link>
                </p>

                <div className="grid gap-12 py-14 md:grid-cols-[2fr_3fr]">
                    <div>
                        <Link href="/" className="flex items-center gap-2.5">
                            <img
                                src="https://leafphp.dev/logo-circle.png"
                                alt=""
                                className="size-8"
                            />
                            <span className="font-display text-xl font-semibold tracking-tight">
                                {appName}
                            </span>
                        </Link>
                        <p className="mt-4 max-w-xs text-sm text-muted-foreground">
                            Repeat your one-line description here, for visitors
                            who scroll to the bottom first.
                        </p>
                    </div>

                    <nav
                        aria-label="Footer"
                        className="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3"
                    >
                        {columns.map((column) => (
                            <div key={column.heading}>
                                <p className="font-medium">{column.heading}</p>
                                <ul className="mt-4 grid gap-3">
                                    {column.links.map((link) => (
                                        <li key={link.href}>
                                            {link.href.includes("#") ? (
                                                <a
                                                    href={link.href}
                                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                                >
                                                    {link.label}
                                                </a>
                                            ) : (
                                                <Link
                                                    href={link.href}
                                                    className="text-muted-foreground transition-colors hover:text-foreground"
                                                >
                                                    {link.label}
                                                </Link>
                                            )}
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        ))}
                    </nav>
                </div>

                <p className="border-t py-6 text-sm text-muted-foreground">
                    &copy; {new Date().getFullYear()} {appName}
                </p>
            </div>
        </footer>
    );
}
