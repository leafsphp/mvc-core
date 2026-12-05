import { useMemo, useState } from "react";
import { Head } from "@inertiajs/react";
import { ArrowDownWideNarrow, LayoutGrid, List, Plus, Search } from "lucide-react";

import Layout from "@/layouts/app-layout";
import { cn } from "@/utils";

const control =
    "h-9 rounded-md border border-input bg-background text-sm transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]";

export default function Dashboard({ projects = [], usage = [] }) {
    const [query, setQuery] = useState("");
    const [status, setStatus] = useState("all");
    const [ascending, setAscending] = useState(true);
    const [view, setView] = useState("grid");

    const shown = useMemo(() => {
        return projects
            .filter((project) => status === "all" || project.status === status)
            .filter((project) =>
                project.name.toLowerCase().includes(query.toLowerCase()),
            )
            .sort(
                (a, b) => (ascending ? 1 : -1) * a.name.localeCompare(b.name),
            );
    }, [projects, query, status, ascending]);

    return (
        <Layout
            variant="sidebar"
            breadcrumbs={[
                {
                    title: "Dashboard",
                    href: "/dashboard",
                },
            ]}
        >
            <Head title="Dashboard" />

            <div className="mx-auto w-full max-w-6xl p-4 md:p-8">
                <h1 className="text-2xl font-semibold">Projects</h1>

                <div className="mt-8 grid gap-10 xl:grid-cols-[minmax(0,1fr)_19rem]">
                    <section aria-label="Projects">
                        <div className="flex flex-wrap items-center gap-2">
                            <label className="relative min-w-48 flex-1">
                                <span className="sr-only">
                                    Search for a project
                                </span>
                                <Search className="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                                <input
                                    type="search"
                                    value={query}
                                    onChange={(e) => setQuery(e.target.value)}
                                    placeholder="Search for a project"
                                    className={cn(
                                        control,
                                        "w-full pl-9 pr-3 placeholder:text-muted-foreground/70 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30",
                                    )}
                                />
                            </label>

                            <label>
                                <span className="sr-only">Filter by status</span>
                                <select
                                    value={status}
                                    onChange={(e) => setStatus(e.target.value)}
                                    className={cn(
                                        control,
                                        "border-dashed px-3 font-medium focus-visible:outline-2 focus-visible:outline-ring/30",
                                    )}
                                >
                                    <option value="all">Any status</option>
                                    <option value="active">Active</option>
                                    <option value="paused">Paused</option>
                                </select>
                            </label>

                            <button
                                type="button"
                                onClick={() => setAscending(!ascending)}
                                className={cn(
                                    control,
                                    "inline-flex items-center gap-2 px-3 font-medium",
                                )}
                            >
                                <ArrowDownWideNarrow className="size-4 text-muted-foreground" />
                                {ascending ? "Name, A to Z" : "Name, Z to A"}
                            </button>

                            <div className="ml-auto flex items-center gap-2">
                                <div
                                    className="flex items-center rounded-md border border-input p-0.5"
                                    role="group"
                                    aria-label="Layout"
                                >
                                    {[
                                        ["grid", "Grid", LayoutGrid],
                                        ["list", "List", List],
                                    ].map(([value, label, Icon]) => (
                                        <button
                                            key={value}
                                            type="button"
                                            onClick={() => setView(value)}
                                            aria-pressed={view === value}
                                            className="inline-flex size-7 items-center justify-center rounded-sm text-muted-foreground transition-colors hover:text-foreground aria-pressed:bg-accent aria-pressed:text-foreground"
                                        >
                                            <span className="sr-only">
                                                {label}
                                            </span>
                                            <Icon className="size-4" />
                                        </button>
                                    ))}
                                </div>

                                <a
                                    href="#"
                                    className="inline-flex h-9 items-center gap-1.5 rounded-md bg-primary px-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                                >
                                    <Plus className="size-4" />
                                    New project
                                </a>
                            </div>
                        </div>

                        <ul
                            className={cn(
                                "mt-4",
                                view === "grid"
                                    ? "grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
                                    : "divide-y overflow-hidden rounded-lg border",
                            )}
                        >
                            {shown.map((project) => (
                                <li key={project.name}>
                                    <a
                                        href="#"
                                        className={cn(
                                            "flex bg-card transition-colors hover:bg-accent/50",
                                            view === "grid"
                                                ? "min-h-40 flex-col justify-between rounded-lg border p-5 hover:border-foreground/20"
                                                : "items-center justify-between gap-4 px-5 py-3.5",
                                        )}
                                    >
                                        <span className="block">
                                            <span className="block font-medium">
                                                {project.name}
                                            </span>
                                            <span className="mt-0.5 block text-sm text-muted-foreground">
                                                {project.region}
                                            </span>
                                        </span>
                                        <span
                                            className={cn(
                                                "flex items-center gap-2 text-sm",
                                                project.status === "active"
                                                    ? "text-foreground"
                                                    : "text-muted-foreground",
                                            )}
                                        >
                                            <span
                                                className={cn(
                                                    "size-2 rounded-full",
                                                    project.status === "active"
                                                        ? "bg-success"
                                                        : "bg-muted-foreground/40",
                                                )}
                                            />
                                            {project.status === "active"
                                                ? "Active"
                                                : "Paused"}
                                        </span>
                                    </a>
                                </li>
                            ))}
                        </ul>

                        {shown.length === 0 && (
                            <p className="mt-4 rounded-lg border border-dashed px-5 py-10 text-center text-sm text-muted-foreground">
                                No projects match your search.
                            </p>
                        )}
                    </section>

                    <aside aria-label="Plan usage">
                        <div className="flex items-start justify-between gap-4">
                            <div>
                                <h2 className="font-sans text-sm font-semibold tracking-normal">
                                    Free plan usage
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Current billing cycle
                                </p>
                            </div>
                            <a
                                href="#"
                                className={cn(
                                    control,
                                    "inline-flex h-8 items-center px-3 text-[13px] font-medium",
                                )}
                            >
                                Upgrade
                            </a>
                        </div>

                        <ul className="mt-4 divide-y text-sm">
                            {usage.map((item) => (
                                <li
                                    key={item.label}
                                    className="flex items-center gap-3 py-3"
                                >
                                    {/* A ring that fills with the share of the limit used */}
                                    <svg
                                        className="size-4 shrink-0 -rotate-90"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true"
                                    >
                                        <circle
                                            cx="10"
                                            cy="10"
                                            r="8"
                                            fill="none"
                                            strokeWidth="2.5"
                                            className="stroke-border"
                                        />
                                        <circle
                                            cx="10"
                                            cy="10"
                                            r="8"
                                            fill="none"
                                            strokeWidth="2.5"
                                            strokeLinecap="round"
                                            pathLength="100"
                                            strokeDasharray={`${Math.min(100, Math.round((item.used / item.limit) * 100))} 100`}
                                            className="stroke-primary"
                                        />
                                    </svg>
                                    <span className="text-muted-foreground">
                                        {item.label}
                                    </span>
                                    <span className="ml-auto tabular-nums">
                                        {item.used.toLocaleString("en")}{" "}
                                        <span className="text-muted-foreground">
                                            / {item.limit.toLocaleString("en")}{" "}
                                            {item.unit}
                                        </span>
                                    </span>
                                </li>
                            ))}
                        </ul>
                    </aside>
                </div>
            </div>
        </Layout>
    );
}
