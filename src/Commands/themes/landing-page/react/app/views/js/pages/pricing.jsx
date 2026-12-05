import { Link } from "@inertiajs/react";
import { useState } from "react";
import SiteLayout, { useSignIn } from "@/layouts/site-layout";

// Sample plans so the page has a shape. Replace the names, prices and lists with your own.
// yearly is the price per month when billed for a year.
const plans = [
    {
        name: "Free",
        text: "Say who this plan is for.",
        monthly: 0,
        yearly: 0,
        features: [
            "What the free plan includes",
            "A limit worth stating",
            "How to get help",
        ],
    },
    {
        name: "Pro",
        text: "Say who this plan is for.",
        monthly: 19,
        yearly: 15,
        featured: true,
        features: [
            "Everything in Free",
            "The feature people upgrade for",
            "A higher limit",
            "Faster help",
        ],
    },
    {
        name: "Team",
        text: "Say who this plan is for.",
        monthly: 49,
        yearly: 39,
        features: [
            "Everything in Pro",
            "What teams need",
            "Controls for an admin",
            "A named contact",
        ],
    },
];

const period =
    "inline-flex h-9 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background";

export default function Pricing() {
    const { hasAuth } = useSignIn();
    const [yearly, setYearly] = useState(false);

    return (
        <SiteLayout
            title="Pricing"
            description="Replace this with one sentence about your pricing."
        >
            <section className="mx-auto w-full max-w-6xl px-4 pb-24 pt-16 sm:px-6 sm:pt-24">
                <div className="mx-auto max-w-2xl text-center">
                    <h1 className="text-5xl font-semibold sm:text-6xl">
                        Say what it costs, plainly.
                    </h1>
                    <p className="mt-5 text-lg text-muted-foreground">
                        One line on how pricing works. Name the free option if
                        you have one.
                    </p>

                    <div
                        className="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]"
                        role="group"
                        aria-label="Billing period"
                    >
                        <button
                            type="button"
                            onClick={() => setYearly(false)}
                            aria-pressed={!yearly}
                            className={period}
                        >
                            Monthly
                        </button>
                        <button
                            type="button"
                            onClick={() => setYearly(true)}
                            aria-pressed={yearly}
                            className={period}
                        >
                            Yearly
                        </button>
                    </div>
                </div>

                <ul className="mt-12 grid gap-4 lg:grid-cols-3">
                    {plans.map((plan) => {
                        const featured = plan.featured ?? false;
                        const soft = featured
                            ? "opacity-70"
                            : "text-muted-foreground";
                        const choose = `mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors ${featured ? "bg-primary text-primary-foreground hover:bg-primary/90" : "border hover:bg-accent"}`;

                        return (
                            <li
                                key={plan.name}
                                className={`flex flex-col rounded-xl border p-6 sm:p-8 ${featured ? "border-foreground bg-foreground text-background" : "bg-card dark:bg-white/[0.04]"}`}
                            >
                                <h2 className="text-2xl font-semibold">
                                    {plan.name}
                                </h2>
                                <p className={`mt-1 ${soft}`}>{plan.text}</p>

                                <p className="mt-8 flex items-baseline gap-2">
                                    <span className="font-display text-5xl font-semibold tracking-tight tabular-nums">
                                        $
                                        <span>
                                            {yearly
                                                ? plan.yearly
                                                : plan.monthly}
                                        </span>
                                    </span>
                                    <span className={`text-sm ${soft}`}>
                                        a month
                                        {yearly && plan.yearly > 0 && (
                                            <span>, billed yearly</span>
                                        )}
                                    </span>
                                </p>

                                {hasAuth ? (
                                    <Link
                                        href="/auth/register"
                                        className={choose}
                                    >
                                        Choose {plan.name}
                                    </Link>
                                ) : (
                                    <a href="#" className={choose}>
                                        Choose {plan.name}
                                    </a>
                                )}

                                <ul
                                    className={`mt-8 grid gap-3 border-t pt-8 text-sm ${featured ? "border-background/20" : ""}`}
                                >
                                    {plan.features.map((feature) => (
                                        <li
                                            key={feature}
                                            className="flex items-start gap-3"
                                        >
                                            <svg
                                                className={`mt-0.5 size-4 shrink-0 ${featured ? "text-primary" : "text-link"}`}
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                strokeWidth="2.5"
                                                strokeLinecap="round"
                                                strokeLinejoin="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M20 6 9 17l-5-5"></path>
                                            </svg>
                                            {feature}
                                        </li>
                                    ))}
                                </ul>
                            </li>
                        );
                    })}
                </ul>

                <p className="mt-10 text-center text-sm text-muted-foreground">
                    Add the small print here: currency, taxes and how to cancel.
                </p>
            </section>
        </SiteLayout>
    );
}
