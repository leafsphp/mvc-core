import { Link } from "@inertiajs/react";
import { useState } from "react";
import SiteLayout, { appName, useSignIn } from "@/layouts/site-layout";

// Everything on this page is placeholder copy that says what belongs in its place.
// Replace it section by section with your own.

// The two large cards. art picks the drawing at the bottom of the card: "columns" or "grid".
const highlights = [
    {
        title: "Name your main feature",
        text: "Say what it does and what the visitor gets from it. Two sentences is plenty for a card this size.",
        art: "columns",
    },
    {
        title: "Name your second feature",
        text: "Pick the thing people ask about most. Swap the drawing below for a real screenshot when you have one.",
        art: "grid",
    },
];

// The four small cards
const features = [
    {
        title: "A smaller feature",
        text: "One line on what it is and why it matters.",
        icon: <path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>,
    },
    {
        title: "Another feature",
        text: "Keep these short so the row stays even.",
        icon: <path d="M12 3 4 6v6c0 5 3.4 8 8 9 4.6-1 8-4 8-9V6z"></path>,
    },
    {
        title: "A third feature",
        text: "If a number proves the point, use the number.",
        icon: (
            <>
                <circle cx="12" cy="12" r="9"></circle>
                <path d="M12 7v5l3 2"></path>
            </>
        ),
    },
    {
        title: "A fourth feature",
        text: "End the row with what sets you apart.",
        icon: (
            <>
                <path d="M4 7h16"></path>
                <path d="M4 12h16"></path>
                <path d="M4 17h10"></path>
            </>
        ),
    },
];

// Customer stories. Clicking a card opens it.
const stories = [
    {
        name: "First customer",
        summary: "Say in one line what they use you for.",
        quote: "Put a quote from this customer here. The best ones say what changed for them, in their own words.",
        person: "Their name, their role",
    },
    {
        name: "Second customer",
        summary: "Say in one line what they use you for.",
        quote: "A second quote goes here. Pick one that speaks to a different kind of visitor.",
        person: "Their name, their role",
    },
    {
        name: "Third customer",
        summary: "Say in one line what they use you for.",
        quote: "A third quote goes here. Short quotes read well at this size.",
        person: "Their name, their role",
    },
    {
        name: "Fourth customer",
        summary: "Say in one line what they use you for.",
        quote: "A fourth quote goes here. Delete a story from the list if you have fewer than four.",
        person: "Their name, their role",
    },
];

// The wall of short things people have said. Vary the lengths so the wall looks natural.
const voices = [
    {
        handle: "@handle",
        text: "Paste something a customer said about you here.",
    },
    { handle: "@handle", text: "A one-line reaction works well." },
    {
        handle: "@handle",
        text: "Longer ones are fine too. A few sentences from someone describing what they built, how long it took and what surprised them makes the wall feel real.",
    },
    { handle: "@handle", text: "Mix sources: posts, emails, reviews." },
    {
        handle: "@handle",
        text: "Ask before you publish what someone wrote to you in private.",
    },
    {
        handle: "@handle",
        text: "Use the person's real handle and link to the post if it is public.",
    },
    { handle: "@handle", text: "Short." },
    {
        handle: "@handle",
        text: "Eight to twelve of these fills the wall. Add more to the list and the columns grow.",
    },
    {
        handle: "@handle",
        text: 'Specific praise beats general praise. "It saved us a week" says more than "it is great".',
    },
    {
        handle: "@handle",
        text: "Put your favourite near the top of the list.",
    },
    {
        handle: "@handle",
        text: "The wall fades out at the bottom, so the last few are partly hidden.",
    },
    {
        handle: "@handle",
        text: "Replace every one of these before you launch.",
    },
];

// One number worth showing off, and what it counts
const stat = {
    value: "10k",
    title: "Share a number you are proud of",
    text: "Users, downloads, stars, orders. Say what the number counts and why it matters to the person reading.",
    link: { href: "#", label: "Link to the proof" },
};

// The number in the one-number band is drawn out of dots
const dotted = `
    .dotted {
        color: transparent;
        background-image: radial-gradient(circle, var(--primary) 34%, transparent 40%);
        background-size: 0.05em 0.05em;
        -webkit-background-clip: text;
        background-clip: text;
    }
`;

const arrow = (
    <svg
        className="size-4"
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        strokeWidth="2"
        strokeLinecap="round"
        strokeLinejoin="round"
        aria-hidden="true"
    >
        <path d="M5 12h14"></path>
        <path d="m13 6 6 6-6 6"></path>
    </svg>
);

const initial = (name) => name.charAt(0).toUpperCase();

// A simple drawing standing in for a screenshot
function Drawing({ art }) {
    if (art === "columns") {
        return (
            <div className="mx-auto flex h-full max-w-xs items-end gap-2">
                <div className="flex h-4/5 flex-1 flex-col gap-2 rounded-t-md bg-accent p-3">
                    <span className="h-2 w-8 rounded-full bg-foreground/10"></span>
                    <span className="h-2 w-14 rounded-full bg-foreground/10"></span>
                </div>
                <div className="flex h-full flex-1 flex-col gap-2 rounded-t-md bg-primary/15 p-3">
                    <span className="h-2 w-8 rounded-full bg-primary"></span>
                    <span className="h-2 w-14 rounded-full bg-primary"></span>
                </div>
                <div className="flex h-4/5 flex-1 flex-col gap-2 rounded-t-md bg-accent p-3">
                    <span className="h-2 w-8 rounded-full bg-foreground/10"></span>
                    <span className="h-2 w-14 rounded-full bg-foreground/10"></span>
                </div>
            </div>
        );
    }

    return (
        <div className="flex h-full gap-4">
            <div className="flex w-20 shrink-0 flex-col gap-2">
                <span className="mb-2 size-3 rounded-full bg-primary"></span>
                <span className="h-2 w-full rounded-full bg-foreground/10"></span>
                <span className="h-2 w-4/5 rounded-full bg-foreground/10"></span>
                <span className="h-2 w-full rounded-full bg-foreground/10"></span>
                <span className="h-2 w-3/5 rounded-full bg-foreground/10"></span>
            </div>
            <div className="grid flex-1 grid-cols-4 gap-2">
                {Array.from({ length: 12 }, (_, tile) => (
                    <span
                        key={tile}
                        className={`rounded-md ${tile % 3 === 1 ? "bg-foreground/5" : "bg-accent"}`}
                    ></span>
                ))}
            </div>
        </div>
    );
}

export default function Index() {
    const { hasAuth } = useSignIn();
    const startHref = hasAuth ? "/auth/register" : "/pricing";

    // Which customer story is open
    const [active, setActive] = useState(0);

    return (
        <SiteLayout
            title="Home"
            description="Replace this with one sentence that describes your product. Search engines show it under your page title."
        >
            {/* Hero */}
            <section className="mx-auto w-full max-w-6xl px-4 pb-16 pt-16 text-center sm:px-6 sm:pt-24">
                <p className="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-sm font-medium text-muted-foreground">
                    <span className="size-1.5 rounded-full bg-primary"></span>
                    Announce what is new here
                </p>

                <h1 className="mx-auto mt-6 max-w-3xl text-5xl font-semibold sm:text-7xl">
                    Say what {appName} does in one line.
                </h1>
                <p className="mx-auto mt-6 max-w-xl text-lg text-muted-foreground">
                    Follow the headline with who it is for and what they get.
                    Keep it short enough to read in one breath.
                </p>

                <div className="mt-10 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        href={startHref}
                        className="inline-flex h-12 items-center gap-2 rounded-md bg-primary px-6 text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
                    >
                        Get started
                        {arrow}
                    </Link>
                    <a
                        href="#features"
                        className="inline-flex h-12 items-center rounded-md border px-6 text-base font-semibold transition-colors hover:bg-accent"
                    >
                        See how it works
                    </a>
                </div>

                {/* Swap this box for a screenshot or a short video of your product */}
                <div className="mx-auto mt-16 flex aspect-[16/9] w-full max-w-5xl items-center justify-center rounded-xl border border-dashed bg-sidebar px-6 text-muted-foreground">
                    <p>
                        Show your product here: a screenshot or a short video.
                    </p>
                </div>
            </section>

            {/* Features */}
            <section
                id="features"
                className="mx-auto w-full max-w-6xl scroll-mt-16 px-4 py-20 sm:px-6 sm:py-28"
            >
                <div className="flex flex-wrap items-end justify-between gap-6">
                    <h2 className="text-4xl font-semibold sm:text-5xl">
                        <span className="text-muted-foreground">
                            Lead with the reasons
                        </span>
                        <br />
                        to choose {appName}
                    </h2>
                    <Link
                        href="/pricing"
                        className="text-sm font-medium underline underline-offset-4 transition-colors hover:text-link"
                    >
                        See pricing
                    </Link>
                </div>

                <ul className="mt-12 grid gap-4 md:grid-cols-2">
                    {highlights.map((highlight) => (
                        <li
                            key={highlight.title}
                            className="flex flex-col overflow-hidden rounded-xl border bg-card dark:bg-white/[0.03]"
                        >
                            <div className="p-6 sm:p-8">
                                <h3 className="font-sans text-lg font-semibold tracking-normal">
                                    {highlight.title}
                                </h3>
                                <p className="mt-2 max-w-md text-muted-foreground">
                                    {highlight.text}
                                </p>
                            </div>

                            <div
                                className="mx-6 mt-auto h-56 rounded-t-lg border border-b-0 bg-background p-5 sm:mx-8"
                                aria-hidden="true"
                            >
                                <Drawing art={highlight.art} />
                            </div>
                        </li>
                    ))}
                </ul>

                <ul className="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {features.map((feature) => (
                        <li
                            key={feature.title}
                            className="rounded-xl border bg-card p-6 dark:bg-white/[0.03] sm:p-8"
                        >
                            <svg
                                className="size-6 text-link"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                {feature.icon}
                            </svg>
                            <h3 className="mt-5 font-sans text-lg font-semibold tracking-normal">
                                {feature.title}
                            </h3>
                            <p className="mt-1 text-muted-foreground">
                                {feature.text}
                            </p>
                        </li>
                    ))}
                </ul>
            </section>

            {/* Customer stories */}
            <section
                id="customers"
                className="mx-auto w-full max-w-6xl scroll-mt-16 px-4 py-20 sm:px-6 sm:py-28"
            >
                <div className="flex flex-wrap items-end justify-between gap-6">
                    <h2 className="text-4xl font-semibold sm:text-5xl">
                        <span className="text-muted-foreground">
                            Show who already
                        </span>
                        <br />
                        relies on {appName}
                    </h2>
                    <a
                        href="#"
                        className="text-sm font-medium underline underline-offset-4 transition-colors hover:text-link"
                    >
                        More customer stories
                    </a>
                </div>

                <ul className="mt-12 flex flex-col gap-3 md:h-[30rem] md:flex-row">
                    {stories.map((story, index) => (
                        <li
                            key={story.name}
                            className={`min-w-0 overflow-hidden rounded-xl transition-[flex-grow] duration-300 ease-out md:basis-20 ${active === index ? "md:grow" : "md:grow-0"}`}
                        >
                            {active === index ? (
                                // Open: the story
                                <article className="flex h-full min-h-96 flex-col justify-between gap-12 bg-gradient-to-b from-[#8a3414] via-[#c9551f] to-[#e8753a] p-6 text-white sm:p-10">
                                    <div>
                                        <span
                                            className="flex size-10 items-center justify-center rounded-md bg-white font-display text-lg font-semibold text-[#8a3414]"
                                            aria-hidden="true"
                                        >
                                            {initial(story.name)}
                                        </span>
                                        <h3 className="mt-6 font-sans text-lg font-semibold tracking-normal">
                                            {story.name}
                                        </h3>
                                        <p className="mt-1 text-white/80">
                                            {story.summary}
                                        </p>
                                    </div>

                                    <div>
                                        <blockquote className="max-w-2xl font-display text-2xl font-medium leading-snug tracking-tight sm:text-3xl">
                                            {story.quote}
                                        </blockquote>
                                        <p className="mt-5 text-white/80">
                                            {story.person}
                                        </p>
                                        <a
                                            href="#"
                                            className="mt-8 inline-flex items-center gap-2 text-sm font-medium underline underline-offset-4"
                                        >
                                            Read the story
                                            {arrow}
                                        </a>
                                    </div>
                                </article>
                            ) : (
                                // Closed: a narrow card showing the customer's initial
                                <button
                                    type="button"
                                    onClick={() => setActive(index)}
                                    className="flex h-16 w-full items-center gap-4 rounded-xl border bg-card px-5 text-left transition-colors hover:bg-accent dark:bg-white/[0.03] md:h-full md:flex-col md:items-center md:px-0 md:py-8"
                                >
                                    <span
                                        className="flex size-10 shrink-0 items-center justify-center rounded-md bg-foreground font-display text-lg font-semibold text-background"
                                        aria-hidden="true"
                                    >
                                        {initial(story.name)}
                                    </span>
                                    <span className="font-medium md:sr-only">
                                        {story.name}
                                    </span>
                                </button>
                            )}
                        </li>
                    ))}
                </ul>
            </section>

            {/* What people say */}
            <section className="overflow-hidden py-20 sm:py-28">
                <div className="mx-auto max-w-2xl px-4 text-center sm:px-6">
                    <h2 className="text-4xl font-semibold sm:text-5xl">
                        Let your users do the talking
                    </h2>
                    <p className="mt-4 text-lg text-muted-foreground">
                        Collect what people say about {appName} and show it
                        here.
                    </p>
                    <a
                        href="#"
                        className="mt-6 inline-flex h-10 items-center rounded-md border px-4 text-sm font-medium transition-colors hover:bg-accent"
                    >
                        Join the community
                    </a>
                </div>

                <ul className="mx-auto mt-14 max-h-[38rem] max-w-7xl columns-1 gap-4 px-4 [mask-image:linear-gradient(to_bottom,black_55%,transparent)] sm:columns-2 sm:px-6 lg:columns-4">
                    {voices.map((voice) => (
                        <li
                            key={voice.text}
                            className="mb-4 break-inside-avoid rounded-xl border bg-card p-6 dark:bg-white/[0.03]"
                        >
                            <div className="flex items-center gap-3">
                                <span
                                    className="flex size-10 items-center justify-center rounded-full bg-accent text-sm font-medium text-muted-foreground"
                                    aria-hidden="true"
                                >
                                    @
                                </span>
                                <span className="font-medium">
                                    {voice.handle}
                                </span>
                            </div>
                            <p className="mt-4 text-muted-foreground">
                                {voice.text}
                            </p>
                        </li>
                    ))}
                </ul>
            </section>

            {/* One number */}
            <section className="border-y">
                <div className="mx-auto grid w-full max-w-6xl items-center gap-10 px-4 py-20 sm:px-6 md:grid-cols-2">
                    <div>
                        <h2 className="text-4xl font-semibold sm:text-5xl">
                            {stat.title}
                        </h2>
                        <p className="mt-4 max-w-md text-muted-foreground">
                            {stat.text}
                        </p>
                        <a
                            href={stat.link.href}
                            className="mt-6 inline-flex h-10 items-center rounded-md border px-4 text-sm font-medium transition-colors hover:bg-accent"
                        >
                            {stat.link.label}
                        </a>
                    </div>

                    {/* The number is drawn out of dots */}
                    <p
                        className="dotted text-center font-display text-[8rem] font-extrabold leading-none tracking-tight sm:text-[13rem] md:text-right"
                        aria-label={stat.value}
                    >
                        {stat.value}
                    </p>
                </div>
            </section>

            {/* Closing call to action */}
            <section className="mx-auto w-full max-w-6xl px-4 py-24 text-center sm:px-6 sm:py-32">
                <h2 className="text-4xl font-semibold sm:text-5xl">
                    <span className="text-muted-foreground">
                        Make the offer,
                    </span>{" "}
                    one more time
                </h2>

                <div className="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <Link
                        href={startHref}
                        className="inline-flex h-12 items-center rounded-md bg-primary px-6 text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                    >
                        Get started
                    </Link>
                    <Link
                        href="/pricing"
                        className="inline-flex h-12 items-center rounded-md border px-6 text-base font-semibold transition-colors hover:bg-accent"
                    >
                        See pricing
                    </Link>
                </div>
            </section>

            <style>{dotted}</style>
        </SiteLayout>
    );
}
