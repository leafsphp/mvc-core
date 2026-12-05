import { Head, usePage } from "@inertiajs/react";
import Footer from "@/components/layout/footer";
import Navbar from "@/components/layout/navbar";

export const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

// The sign-in links only show when auth is installed.
// Leaf shares an auth prop with every page, and it only carries
// permissions and roles when the auth module is there to fill them in.
export function useSignIn() {
    const { auth } = usePage().props;

    const hasAuth = !!auth && "permissions" in auth && "roles" in auth;
    const signedIn = hasAuth && !!auth.user;

    return { hasAuth, signedIn };
}

// The colours come from the app theme in app/views/css/app.css.
// Change them there to restyle these pages along with the rest of the app.
export default function SiteLayout({ title, description, children }) {
    const { hasAuth, signedIn } = useSignIn();

    return (
        <div className="min-h-svh bg-background text-foreground">
            <Head title={title}>
                {description && (
                    <meta
                        head-key="description"
                        name="description"
                        content={description}
                    />
                )}
            </Head>

            <Navbar appName={appName} hasAuth={hasAuth} signedIn={signedIn} />

            <main>{children}</main>

            <Footer appName={appName} />
        </div>
    );
}
