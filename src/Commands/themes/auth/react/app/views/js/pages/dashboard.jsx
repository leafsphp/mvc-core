import { Link, usePage } from "@inertiajs/react";
import { Check } from "lucide-react";
import { useState } from "react";

import Layout from "@/layouts/app-layout";
import { cn } from "@/utils";

// A short list of things a new app usually changes first.
// Ticking one is remembered in the browser. Replace the list with your own.
const checklist = [
    {
        id: "page",
        title: "Make this page yours",
        file: "app/views/js/pages/dashboard.jsx",
    },
    {
        id: "menu",
        title: "Add a link to the menu",
        file: "app/views/js/components/layout/links.js",
    },
    {
        id: "theme",
        title: "Change the colours",
        file: "app/views/css/app.css",
    },
];

const card = "rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:p-8";

const days = [
    "Sunday",
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday",
];

const months = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

function getGreeting(hour) {
    if (hour < 12) return "Good morning";
    if (hour < 18) return "Good afternoon";

    return "Good evening";
}

function getSavedChecklist() {
    if (typeof window === "undefined") return [];

    try {
        return JSON.parse(localStorage.getItem("dashboard-checklist") || "[]");
    } catch {
        return [];
    }
}

export default function Dashboard() {
    const { user } = usePage().props.auth;
    const [done, setDone] = useState(getSavedChecklist);

    const now = new Date();
    const today = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]}`;
    const greeting = getGreeting(now.getHours());

    const firstName = (user.name ?? "").trim().split(" ")[0] || "there";
    const initial = (user.name ?? "?").charAt(0).toUpperCase();

    const joined = user.created_at
        ? new Date(String(user.created_at).replace(" ", "T"))
        : null;

    const toggle = (id) => {
        const next = done.includes(id)
            ? done.filter((item) => item !== id)
            : [...done, id];

        setDone(next);
        localStorage.setItem("dashboard-checklist", JSON.stringify(next));
    };

    return (
        <Layout title="Dashboard">
            <div className="grid gap-4 *:min-w-0 lg:grid-cols-6">
                {/* Greeting */}
                <section className="flex min-h-72 flex-col justify-between gap-10 rounded-xl bg-primary/10 p-6 sm:p-8 lg:col-span-4">
                    <p className="text-sm font-medium text-link">{today}</p>

                    <div>
                        <h2 className="text-4xl font-semibold sm:text-5xl">
                            {greeting}, {firstName}.
                        </h2>
                        <p className="mt-3 max-w-lg text-muted-foreground">
                            You're signed in. Everything on this page is yours
                            to change.
                        </p>
                    </div>
                </section>

                {/* Account */}
                <section
                    className={cn(
                        card,
                        "flex flex-col justify-between gap-8 lg:col-span-2",
                    )}
                    aria-labelledby="account"
                >
                    <div className="flex items-start justify-between gap-4">
                        <span
                            className="flex size-14 items-center justify-center rounded-full bg-primary font-display text-2xl font-semibold text-primary-foreground"
                            aria-hidden="true"
                        >
                            {initial}
                        </span>
                        <Link
                            href="/settings/profile"
                            className="inline-flex h-8 items-center rounded-md border border-input px-3 text-[13px] font-medium transition-colors hover:border-foreground/30"
                        >
                            Edit profile
                        </Link>
                    </div>

                    <div className="min-w-0">
                        <h2
                            id="account"
                            className="truncate text-xl font-semibold"
                        >
                            {user.name}
                        </h2>
                        <p className="truncate text-sm text-muted-foreground">
                            {user.email}
                        </p>
                        {joined && (
                            <p className="mt-4 text-sm text-muted-foreground">
                                Joined {joined.getDate()}{" "}
                                {months[joined.getMonth()]}{" "}
                                {joined.getFullYear()}
                            </p>
                        )}
                    </div>
                </section>

                {/* Checklist */}
                <section
                    className={cn(card, "lg:col-span-3")}
                    aria-labelledby="checklist"
                >
                    <div className="flex items-baseline justify-between gap-4">
                        <h2 id="checklist" className="text-xl font-semibold">
                            Make it yours
                        </h2>
                        <p className="text-sm tabular-nums text-muted-foreground">
                            {done.length} of {checklist.length} done
                        </p>
                    </div>

                    <div
                        className="mt-4 h-1.5 overflow-hidden rounded-full bg-accent"
                        aria-hidden="true"
                    >
                        <div
                            className="h-full rounded-full bg-primary transition-[width] duration-300"
                            style={{
                                width: `${(done.length / checklist.length) * 100}%`,
                            }}
                        ></div>
                    </div>

                    <ul className="mt-4 divide-y">
                        {checklist.map((item) => (
                            <li key={item.id}>
                                <label className="flex cursor-pointer items-center gap-4 py-3.5">
                                    <input
                                        type="checkbox"
                                        className="peer sr-only"
                                        checked={done.includes(item.id)}
                                        onChange={() => toggle(item.id)}
                                    />
                                    <span className="flex size-5 shrink-0 items-center justify-center rounded-full border border-input text-transparent transition-colors peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ring">
                                        <Check
                                            className="size-3"
                                            strokeWidth={3.5}
                                        />
                                    </span>
                                    <span className="min-w-0 transition-opacity peer-checked:opacity-50">
                                        <span className="block font-medium">
                                            {item.title}
                                        </span>
                                        <code className="block truncate font-mono text-xs text-muted-foreground">
                                            {item.file}
                                        </code>
                                    </span>
                                </label>
                            </li>
                        ))}
                    </ul>
                </section>

                {/* How this page is protected */}
                <section
                    className="flex flex-col rounded-xl bg-[#120e0b] p-6 text-[#f7f4ef] dark:border dark:bg-background sm:p-8 lg:col-span-3"
                    aria-labelledby="protected"
                >
                    <h2 id="protected" className="text-xl font-semibold">
                        Only signed-in visitors get here
                    </h2>
                    <p className="mt-2 text-sm text-[#b5aba0]">
                        This route sits in a group guarded by{" "}
                        <code className="font-mono text-xs text-[#f0955f]">
                            auth.required
                        </code>
                        . Put a route in the same group to protect it too.
                    </p>

                    <pre className="mt-6 flex-1 whitespace-pre-wrap break-words font-mono text-xs leading-relaxed">
                        <code>
                            <span className="text-[#8f867b]">
                                {"// app/routes/_auth.php"}
                            </span>
                            {"\napp()->group("}
                            <span className="text-[#f5b731]">
                                {"'/dashboard'"}
                            </span>
                            {", [\n    "}
                            <span className="text-[#f5b731]">
                                {"'middleware'"}
                            </span>
                            {" => "}
                            <span className="text-[#f0955f]">
                                {"'auth.required'"}
                            </span>
                            {",\n    function () {\n        app()->get("}
                            <span className="text-[#f5b731]">{"'/'"}</span>
                            {", "}
                            <span className="text-[#f5b731]">
                                {"'Auth\\DashboardController@index'"}
                            </span>
                            {");\n    },\n]);"}
                        </code>
                    </pre>
                </section>
            </div>
        </Layout>
    );
}
