import { Link } from "@inertiajs/react";

// The links in the middle of the bar. Add a page by adding it to this list.
const links = [
    { href: "/#features", label: "Features" },
    { href: "/#customers", label: "Customers" },
    { href: "/pricing", label: "Pricing" },
];

const quiet =
    "h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground";

const ink =
    "inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85";

export default function Navbar({ appName, hasAuth = false, signedIn = false }) {
    return (
        <header className="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
            <div className="mx-auto flex h-16 w-full max-w-6xl items-center gap-8 px-4 sm:px-6">
                <Link href="/" className="flex shrink-0 items-center gap-2.5">
                    <img
                        src="https://leafphp.dev/logo-circle.png"
                        alt=""
                        className="size-8"
                    />
                    <span className="font-display text-xl font-semibold tracking-tight">
                        {appName}
                    </span>
                </Link>

                <nav
                    aria-label="Main"
                    className="hidden items-center gap-1 md:flex"
                >
                    {links.map((link) =>
                        // A link to a section of a page is a plain link, so the browser scrolls to it
                        link.href.includes("#") ? (
                            <a
                                key={link.href}
                                href={link.href}
                                className={`inline-flex ${quiet}`}
                            >
                                {link.label}
                            </a>
                        ) : (
                            <Link
                                key={link.href}
                                href={link.href}
                                className={`inline-flex ${quiet}`}
                            >
                                {link.label}
                            </Link>
                        ),
                    )}
                </nav>

                <div className="ml-auto flex items-center gap-2">
                    {signedIn ? (
                        <Link href="/dashboard" className={ink}>
                            Dashboard
                        </Link>
                    ) : hasAuth ? (
                        <>
                            <Link
                                href="/auth/login"
                                className={`hidden sm:inline-flex ${quiet}`}
                            >
                                Log in
                            </Link>
                            <Link href="/auth/register" className={ink}>
                                Get started
                            </Link>
                        </>
                    ) : (
                        <Link href="/pricing" className={ink}>
                            See pricing
                        </Link>
                    )}
                </div>
            </div>
        </header>
    );
}
