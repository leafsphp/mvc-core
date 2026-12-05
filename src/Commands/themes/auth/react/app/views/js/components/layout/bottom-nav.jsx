import { Link, usePage } from "@inertiajs/react";

import { isCurrent, links } from "@/components/layout/links";
import { cn } from "@/utils";

// Phones get the menu as a bar along the bottom, whichever variant is in use
export default function BottomNav({ variant = "sidebar" }) {
    const { url } = usePage();

    return (
        <nav
            aria-label="Main"
            className={cn(
                "fixed inset-x-0 bottom-0 z-30 border-t bg-background/90 backdrop-blur-md",
                variant === "header" ? "md:hidden" : "lg:hidden",
            )}
        >
            <div className="mx-auto flex h-16 max-w-xs items-center justify-around">
                {links.map((link) => (
                    <Link
                        key={link.href}
                        href={link.href}
                        aria-current={
                            isCurrent(url, link.href) ? "page" : undefined
                        }
                        className="flex flex-col items-center gap-1 px-4 text-xs font-medium text-muted-foreground transition-colors hover:text-foreground aria-[current=page]:text-link"
                    >
                        <link.icon className="size-5" />
                        {link.label}
                    </Link>
                ))}
            </div>
        </nav>
    );
}
