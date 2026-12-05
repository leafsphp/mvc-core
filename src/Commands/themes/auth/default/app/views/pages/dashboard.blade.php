@extends('layouts.app-layout', [
    'title' => 'Dashboard',
    'breadcrumbs' => [
        [
            'title' => 'Dashboard',
            'href' => '/dashboard',
        ]
    ]
])

@section('content')
    <div class="mx-auto w-full max-w-6xl p-4 md:p-8" x-data="{
        query: '',
        status: 'all',
        ascending: true,
        view: 'grid',
        projects: {{ json_encode($projects) }},
        get shown() {
            return this.projects
                .filter((project) => this.status === 'all' || project.status === this.status)
                .filter((project) => project.name.toLowerCase().includes(this.query.toLowerCase()))
                .sort((a, b) => (this.ascending ? 1 : -1) * a.name.localeCompare(b.name));
        },
    }">
        <h1 class="text-2xl font-semibold">Projects</h1>

        <div class="mt-8 grid gap-10 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <section aria-label="Projects">
                <div class="flex flex-wrap items-center gap-2">
                    <label class="relative min-w-48 flex-1">
                        <span class="sr-only">Search for a project</span>
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input type="search" x-model="query" placeholder="Search for a project"
                            class="h-9 w-full rounded-md border border-input bg-background pl-9 pr-3 text-sm transition-colors placeholder:text-muted-foreground/70 hover:border-foreground/30 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30 dark:bg-foreground/[0.04]">
                    </label>

                    <label>
                        <span class="sr-only">Filter by status</span>
                        <select x-model="status"
                            class="h-9 rounded-md border border-dashed border-input bg-background px-3 text-sm font-medium transition-colors hover:border-foreground/30 focus-visible:outline-2 focus-visible:outline-ring/30 dark:bg-foreground/[0.04]">
                            <option value="all">Any status</option>
                            <option value="active">Active</option>
                            <option value="paused">Paused</option>
                        </select>
                    </label>

                    <button type="button" @click="ascending = !ascending"
                        class="inline-flex h-9 items-center gap-2 rounded-md border border-input bg-background px-3 text-sm font-medium transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]">
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m3 16 4 4 4-4"></path>
                            <path d="M7 20V4"></path>
                            <path d="M11 4h10"></path>
                            <path d="M11 8h7"></path>
                            <path d="M11 12h4"></path>
                        </svg>
                        <span x-text="ascending ? 'Name, A to Z' : 'Name, Z to A'"></span>
                    </button>

                    <div class="ml-auto flex items-center gap-2">
                        <div class="flex items-center rounded-md border border-input p-0.5" role="group"
                            aria-label="Layout">
                            <button type="button" @click="view = 'grid'" :aria-pressed="view === 'grid'"
                                class="inline-flex size-7 items-center justify-center rounded-sm text-muted-foreground transition-colors hover:text-foreground aria-pressed:bg-accent aria-pressed:text-foreground">
                                <span class="sr-only">Grid</span>
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="7" height="7" x="3" y="3" rx="1"></rect>
                                    <rect width="7" height="7" x="14" y="3" rx="1"></rect>
                                    <rect width="7" height="7" x="14" y="14" rx="1"></rect>
                                    <rect width="7" height="7" x="3" y="14" rx="1"></rect>
                                </svg>
                            </button>
                            <button type="button" @click="view = 'list'" :aria-pressed="view === 'list'"
                                class="inline-flex size-7 items-center justify-center rounded-sm text-muted-foreground transition-colors hover:text-foreground aria-pressed:bg-accent aria-pressed:text-foreground">
                                <span class="sr-only">List</span>
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 6h.01"></path>
                                    <path d="M3 12h.01"></path>
                                    <path d="M3 18h.01"></path>
                                    <path d="M8 6h13"></path>
                                    <path d="M8 12h13"></path>
                                    <path d="M8 18h13"></path>
                                </svg>
                            </button>
                        </div>

                        <a href="#"
                            class="inline-flex h-9 items-center gap-1.5 rounded-md bg-primary px-3 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="M12 5v14"></path>
                            </svg>
                            New project
                        </a>
                    </div>
                </div>

                <ul class="mt-4" :class="view === 'grid' ? 'grid gap-4 sm:grid-cols-2 lg:grid-cols-3' : 'divide-y overflow-hidden rounded-lg border'">
                    <template x-for="project in shown" :key="project.name">
                        <li>
                            <a href="#" class="flex bg-card transition-colors hover:bg-accent/50"
                                :class="view === 'grid' ? 'min-h-40 flex-col justify-between rounded-lg border p-5 hover:border-foreground/20' : 'items-center justify-between gap-4 px-5 py-3.5'">
                                <span class="block">
                                    <span class="block font-medium" x-text="project.name"></span>
                                    <span class="mt-0.5 block text-sm text-muted-foreground" x-text="project.region"></span>
                                </span>
                                <span class="flex items-center gap-2 text-sm"
                                    :class="project.status === 'active' ? 'text-foreground' : 'text-muted-foreground'">
                                    <span class="size-2 rounded-full"
                                        :class="project.status === 'active' ? 'bg-success' : 'bg-muted-foreground/40'"></span>
                                    <span x-text="project.status === 'active' ? 'Active' : 'Paused'"></span>
                                </span>
                            </a>
                        </li>
                    </template>
                </ul>

                <template x-if="shown.length === 0">
                    <p class="mt-4 rounded-lg border border-dashed px-5 py-10 text-center text-sm text-muted-foreground">
                        No projects match your search.
                    </p>
                </template>
            </section>

            <aside aria-label="Plan usage">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-sans text-sm font-semibold tracking-normal">Free plan usage</h2>
                        <p class="text-sm text-muted-foreground">Current billing cycle</p>
                    </div>
                    <a href="#"
                        class="inline-flex h-8 items-center rounded-md border border-input bg-background px-3 text-[13px] font-medium transition-colors hover:border-foreground/30 dark:bg-foreground/[0.04]">
                        Upgrade
                    </a>
                </div>

                <ul class="mt-4 divide-y text-sm">
                    @foreach ($usage as $item)
                        <li class="flex items-center gap-3 py-3">
                            {{-- A ring that fills with the share of the limit used --}}
                            <svg class="size-4 shrink-0 -rotate-90" viewBox="0 0 20 20" aria-hidden="true">
                                <circle cx="10" cy="10" r="8" fill="none" stroke-width="2.5" class="stroke-border"></circle>
                                <circle cx="10" cy="10" r="8" fill="none" stroke-width="2.5" stroke-linecap="round"
                                    pathLength="100" stroke-dasharray="{{ min(100, round(($item['used'] / $item['limit']) * 100)) }} 100"
                                    class="stroke-primary"></circle>
                            </svg>
                            <span class="text-muted-foreground">{{ $item['label'] }}</span>
                            <span class="ml-auto tabular-nums">
                                {{ number_format($item['used'], $item['used'] < 1 ? 1 : 0) }}
                                <span class="text-muted-foreground">/ {{ number_format($item['limit']) }} {{ $item['unit'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </div>
@endsection
