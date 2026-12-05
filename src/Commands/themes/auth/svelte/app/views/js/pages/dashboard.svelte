<script>
    import { ArrowDownWideNarrow, LayoutGrid, List, Plus, Search } from "lucide-svelte";

    import Layout from "@/layouts/app-layout.svelte";

    const { projects = [], usage = [] } = $props();

    let query = $state("");
    let status = $state("all");
    let ascending = $state(true);
    let view = $state("grid");

    const layouts = [
        { value: "grid", label: "Grid", icon: LayoutGrid },
        { value: "list", label: "List", icon: List },
    ];

    const shown = $derived(
        projects
            .filter((project) => status === "all" || project.status === status)
            .filter((project) =>
                project.name.toLowerCase().includes(query.toLowerCase()),
            )
            .sort((a, b) => (ascending ? 1 : -1) * a.name.localeCompare(b.name)),
    );

    const share = (item) =>
        Math.min(100, Math.round((item.used / item.limit) * 100));

    const control =
        "h-9 rounded-md border border-input bg-background text-sm transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]";
</script>

<svelte:head>
    <title>Dashboard</title>
</svelte:head>

<Layout
    breadcrumbs={[
        {
            title: "Dashboard",
            href: "/dashboard",
        },
    ]}
>
    <div class="mx-auto w-full max-w-6xl p-4 md:p-8">
        <h1 class="text-2xl font-semibold">Projects</h1>

        <div class="mt-8 grid gap-10 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <section aria-label="Projects">
                <div class="flex flex-wrap items-center gap-2">
                    <label class="relative min-w-48 flex-1">
                        <span class="sr-only">Search for a project</span>
                        <Search
                            class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            type="search"
                            bind:value={query}
                            placeholder="Search for a project"
                            class="{control} w-full pl-9 pr-3 placeholder:text-muted-foreground/70 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30"
                        />
                    </label>

                    <label>
                        <span class="sr-only">Filter by status</span>
                        <select
                            bind:value={status}
                            class="{control} border-dashed px-3 font-medium focus-visible:outline-2 focus-visible:outline-ring/30"
                        >
                            <option value="all">Any status</option>
                            <option value="active">Active</option>
                            <option value="paused">Paused</option>
                        </select>
                    </label>

                    <button
                        type="button"
                        onclick={() => (ascending = !ascending)}
                        class="{control} inline-flex items-center gap-2 px-3 font-medium"
                    >
                        <ArrowDownWideNarrow class="size-4 text-muted-foreground" />
                        {ascending ? "Name, A to Z" : "Name, Z to A"}
                    </button>

                    <div class="ml-auto flex items-center gap-2">
                        <div
                            class="flex items-center rounded-md border border-input p-0.5"
                            role="group"
                            aria-label="Layout"
                        >
                            {#each layouts as layout (layout.value)}
                                <button
                                    type="button"
                                    onclick={() => (view = layout.value)}
                                    aria-pressed={view === layout.value}
                                    class="inline-flex size-7 items-center justify-center rounded-sm text-muted-foreground transition-colors hover:text-foreground aria-pressed:bg-accent aria-pressed:text-foreground"
                                >
                                    <span class="sr-only">{layout.label}</span>
                                    <layout.icon class="size-4" />
                                </button>
                            {/each}
                        </div>

                        <a
                            href="#"
                            class="inline-flex h-9 items-center gap-1.5 rounded-md bg-primary px-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90"
                        >
                            <Plus class="size-4" />
                            New project
                        </a>
                    </div>
                </div>

                <ul
                    class="mt-4 {view === 'grid'
                        ? 'grid gap-4 sm:grid-cols-2 lg:grid-cols-3'
                        : 'divide-y overflow-hidden rounded-lg border'}"
                >
                    {#each shown as project (project.name)}
                        <li>
                            <a
                                href="#"
                                class="flex bg-card transition-colors hover:bg-accent/50 {view === 'grid'
                                    ? 'min-h-40 flex-col justify-between rounded-lg border p-5 hover:border-foreground/20'
                                    : 'items-center justify-between gap-4 px-5 py-3.5'}"
                            >
                                <span class="block">
                                    <span class="block font-medium">{project.name}</span>
                                    <span class="mt-0.5 block text-sm text-muted-foreground"
                                        >{project.region}</span
                                    >
                                </span>
                                <span
                                    class="flex items-center gap-2 text-sm {project.status === 'active'
                                        ? 'text-foreground'
                                        : 'text-muted-foreground'}"
                                >
                                    <span
                                        class="size-2 rounded-full {project.status === 'active'
                                            ? 'bg-success'
                                            : 'bg-muted-foreground/40'}"
                                    ></span>
                                    {project.status === "active" ? "Active" : "Paused"}
                                </span>
                            </a>
                        </li>
                    {/each}
                </ul>

                {#if shown.length === 0}
                    <p
                        class="mt-4 rounded-lg border border-dashed px-5 py-10 text-center text-sm text-muted-foreground"
                    >
                        No projects match your search.
                    </p>
                {/if}
            </section>

            <aside aria-label="Plan usage">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-sans text-sm font-semibold tracking-normal">
                            Free plan usage
                        </h2>
                        <p class="text-sm text-muted-foreground">
                            Current billing cycle
                        </p>
                    </div>
                    <a
                        href="#"
                        class="{control} inline-flex h-8 items-center px-3 text-[13px] font-medium"
                    >
                        Upgrade
                    </a>
                </div>

                <ul class="mt-4 divide-y text-sm">
                    {#each usage as item (item.label)}
                        <li class="flex items-center gap-3 py-3">
                            <!-- A ring that fills with the share of the limit used -->
                            <svg
                                class="size-4 shrink-0 -rotate-90"
                                viewBox="0 0 20 20"
                                aria-hidden="true"
                            >
                                <circle
                                    cx="10"
                                    cy="10"
                                    r="8"
                                    fill="none"
                                    stroke-width="2.5"
                                    class="stroke-border"
                                />
                                <circle
                                    cx="10"
                                    cy="10"
                                    r="8"
                                    fill="none"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    pathLength="100"
                                    stroke-dasharray="{share(item)} 100"
                                    class="stroke-primary"
                                />
                            </svg>
                            <span class="text-muted-foreground">{item.label}</span>
                            <span class="ml-auto tabular-nums">
                                {item.used.toLocaleString("en")}
                                <span class="text-muted-foreground"
                                    >/ {item.limit.toLocaleString("en")}
                                    {item.unit}</span
                                >
                            </span>
                        </li>
                    {/each}
                </ul>
            </aside>
        </div>
    </div>
</Layout>
