import { Link, usePage } from "@inertiajs/react";

import AccountMenu from "@/components/layout/account-menu";
import { isCurrent, links } from "@/components/layout/links";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

// The 'header' variant: logo, the menu and the account button in a bar that stays at the top
export default function Topbar() {
    const { url } = usePage();

    return (
        <header className="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
            <div className="mx-auto flex h-16 w-full max-w-7xl items-center gap-8 px-4 sm:px-6">
                <Link
                    href="/dashboard"
                    className="flex shrink-0 items-center gap-2.5"
                >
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
                    className="hidden h-full items-stretch gap-1 md:flex"
                >
                    {links.map((link) => (
                        <Link
                            key={link.href}
                            href={link.href}
                            aria-current={
                                isCurrent(url, link.href) ? "page" : undefined
                            }
                            className="group relative flex items-center gap-2 px-3 text-sm font-medium text-muted-foreground transition-colors after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-t-full after:bg-transparent hover:text-foreground aria-[current=page]:text-foreground aria-[current=page]:after:bg-primary"
                        >
                            <link.icon className="size-4 shrink-0 group-aria-[current=page]:text-link" />
                            {link.label}
                        </Link>
                    ))}
                </nav>

                <div className="ml-auto flex items-center gap-2">
                    <a
                        href="https://leafphp.dev/docs/"
                        target="_blank"
                        rel="noreferrer"
                        className="hidden h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex"
                    >
                        Docs
                    </a>

                    <AccountMenu />
                </div>
            </div>
        </header>
    );
}
