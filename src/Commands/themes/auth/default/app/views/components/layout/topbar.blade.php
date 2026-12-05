@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? '?', 0, 1));
@endphp

<header class="sticky top-0 z-30 flex h-12 shrink-0 items-center gap-3 border-b bg-background px-3">
    <a href="/dashboard" class="flex size-6 shrink-0 items-center justify-center" aria-label="Dashboard">
        <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-6">
    </a>

    <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-3 text-sm">
        <span class="text-muted-foreground/50" aria-hidden="true">/</span>
        <span class="truncate font-medium">{{ _env('APP_NAME', 'Leaf MVC') }}</span>

        @foreach ($breadcrumbs ?? [] as $breadcrumb)
            <span class="text-muted-foreground/50" aria-hidden="true">/</span>
            @if ($loop->last)
                <span aria-current="page" class="truncate text-muted-foreground">{{ $breadcrumb['title'] }}</span>
            @else
                <a href="{{ $breadcrumb['href'] }}"
                    class="truncate text-muted-foreground transition-colors hover:text-foreground">{{ $breadcrumb['title'] }}</a>
            @endif
        @endforeach
    </nav>

    <div class="ml-auto flex items-center gap-1">
        <a href="https://leafphp.dev/docs/" target="_blank" rel="noreferrer"
            class="hidden h-8 items-center rounded-md px-3 text-[13px] font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex">
            Docs
        </a>

        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
            <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
                class="flex size-8 items-center justify-center rounded-full bg-secondary text-xs font-medium transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                <span class="sr-only">Account menu</span>
                <span aria-hidden="true">{{ $initial }}</span>
            </button>

            <template x-if="open">
                <div role="menu"
                    class="absolute right-0 top-full z-50 mt-2 w-60 rounded-lg border bg-popover p-1 text-sm text-popover-foreground shadow-md">
                    <div class="px-2 py-1.5">
                        <p class="truncate font-medium">{{ $user->name }}</p>
                        <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                    </div>

                    <div class="-mx-1 my-1 h-px bg-border"></div>

                    <a role="menuitem" href="/settings/profile"
                        class="flex items-center gap-2 rounded-md px-2 py-1.5 transition-colors hover:bg-accent">
                        <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"></circle>
                            <path d="M4 20a8 8 0 0 1 16 0"></path>
                        </svg>
                        Profile settings
                    </a>

                    <div class="-mx-1 my-1 h-px bg-border"></div>

                    <form action="/auth/logout" method="post">
                        <button type="submit" role="menuitem"
                            class="flex w-full items-center gap-2 rounded-md px-2 py-1.5 text-left transition-colors hover:bg-accent">
                            <svg class="size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <path d="m16 17 5-5-5-5"></path>
                                <path d="M21 12H9"></path>
                            </svg>
                            Log out
                        </button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</header>
