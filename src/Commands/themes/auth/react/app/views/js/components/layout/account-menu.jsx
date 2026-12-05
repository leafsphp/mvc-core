import { Link, usePage } from "@inertiajs/react";
import { ChevronDown } from "lucide-react";
import { useEffect, useRef, useState } from "react";

import { cn } from "@/utils";

export default function AccountMenu({ withName = false }) {
    const { user } = usePage().props.auth;
    const [open, setOpen] = useState(false);
    const menu = useRef(null);

    const initial = (user?.name ?? "?").charAt(0).toUpperCase();

    // Close the menu on a click outside it or on Escape
    useEffect(() => {
        if (!open) return;

        const onClick = (event) => {
            if (!menu.current?.contains(event.target)) {
                setOpen(false);
            }
        };

        const onKeyDown = (event) => {
            if (event.key === "Escape") {
                setOpen(false);
            }
        };

        document.addEventListener("click", onClick);
        document.addEventListener("keydown", onKeyDown);

        return () => {
            document.removeEventListener("click", onClick);
            document.removeEventListener("keydown", onKeyDown);
        };
    }, [open]);

    return (
        <div className="relative shrink-0" ref={menu}>
            <button
                type="button"
                onClick={() => setOpen(!open)}
                aria-haspopup="menu"
                aria-expanded={open}
                className={cn(
                    "flex items-center gap-2.5 rounded-full p-1 text-left transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring",
                    withName && "sm:pr-3",
                )}
            >
                <span className="sr-only">Account menu</span>
                <span
                    className="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground"
                    aria-hidden="true"
                >
                    {initial}
                </span>

                {withName && (
                    <>
                        <span
                            className="hidden max-w-40 truncate text-sm font-medium sm:block"
                            aria-hidden="true"
                        >
                            {user?.name}
                        </span>
                        <ChevronDown
                            className="hidden size-4 shrink-0 text-muted-foreground sm:block"
                            aria-hidden="true"
                        />
                    </>
                )}
            </button>

            {open && (
                <div
                    role="menu"
                    className="absolute right-0 top-full z-50 mt-2 w-60 rounded-xl border bg-popover p-1.5 text-sm text-popover-foreground shadow-lg"
                >
                    <div className="px-2.5 py-2">
                        <p className="truncate font-medium">{user?.name}</p>
                        <p className="truncate text-xs text-muted-foreground">
                            {user?.email}
                        </p>
                    </div>

                    <div className="-mx-1.5 my-1 h-px bg-border"></div>

                    <Link
                        role="menuitem"
                        href="/settings/profile"
                        onClick={() => setOpen(false)}
                        className="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent"
                    >
                        Profile settings
                    </Link>
                    <a
                        role="menuitem"
                        href="https://leafphp.dev/docs/"
                        target="_blank"
                        rel="noreferrer"
                        className="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent"
                    >
                        Documentation
                    </a>

                    <div className="-mx-1.5 my-1 h-px bg-border"></div>

                    <Link
                        role="menuitem"
                        href="/auth/logout"
                        method="post"
                        as="button"
                        className="flex w-full items-center rounded-md px-2.5 py-2 text-left transition-colors hover:bg-accent"
                    >
                        Log out
                    </Link>
                </div>
            )}
        </div>
    );
}
