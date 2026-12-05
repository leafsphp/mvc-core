import { useForm } from "@inertiajs/react";

export default function WaitlistForm() {
    const { data, setData, post, errors, processing, wasSuccessful } = useForm({
        email: "",
    });

    const submit = (e) => {
        e.preventDefault();

        post("/waitlist");
    };

    if (wasSuccessful) {
        return (
            <div
                role="status"
                className="flex items-center gap-4 rounded-xl border bg-card p-5 text-left dark:bg-white/[0.04]"
            >
                <span className="flex size-10 shrink-0 items-center justify-center rounded-full bg-success/10 text-success">
                    <svg
                        className="size-5"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2.5"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                    >
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </span>
                <div>
                    <p className="font-medium">You're on the list.</p>
                    <p className="text-sm text-muted-foreground">
                        Watch your inbox. Your invite will arrive there.
                    </p>
                </div>
            </div>
        );
    }

    return (
        <form onSubmit={submit}>
            <div className="flex items-center gap-2 rounded-full border border-input bg-card p-1.5 pl-5 transition-colors focus-within:border-ring dark:bg-white/[0.04]">
                <label htmlFor="email" className="sr-only">
                    Email address
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="you@example.com"
                    required
                    autoComplete="email"
                    value={data.email}
                    onChange={(e) => setData("email", e.target.value)}
                    aria-invalid={errors.email ? "true" : undefined}
                    aria-describedby={errors.email ? "email-error" : undefined}
                    className="h-10 min-w-0 flex-1 bg-transparent text-base outline-none placeholder:text-muted-foreground/70"
                />

                <button
                    type="submit"
                    disabled={processing}
                    className="inline-flex h-10 shrink-0 items-center rounded-full bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring disabled:pointer-events-none disabled:opacity-50"
                >
                    Join the waitlist
                </button>
            </div>

            {errors.email ? (
                <p id="email-error" className="mt-3 text-sm text-destructive">
                    {errors.email}
                </p>
            ) : (
                <p className="mt-3 text-sm text-muted-foreground">
                    One email when we open. Nothing else.
                </p>
            )}
        </form>
    );
}
