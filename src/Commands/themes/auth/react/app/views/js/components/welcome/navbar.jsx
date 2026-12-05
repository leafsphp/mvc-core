import { Link } from "@inertiajs/react";

export default function Navbar({ auth }) {
    return (
        <header className="w-full py-2 max-w-7xl mx-auto px-4 flex items-center justify-between">
            <nav className="-mx-3 flex flex-1 justify-end">
                {!auth.user ? (
                    <>
                        <Link
                            className="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                            href="/auth/login"
                        >
                            Log in
                        </Link>
                        <Link
                            className="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                            href="/auth/register"
                        >
                            Register
                        </Link>
                    </>
                ) : (
                    <Link
                        className="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                        href="/dashboard"
                    >
                        Dashboard
                    </Link>
                )}
            </nav>
        </header>
    );
}
