@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? '?', 0, 1));

    // Add a page to the menu by adding it to this list.
    $links = [
        ['href' => '/dashboard', 'label' => 'Dashboard'],
        ['href' => '/settings/profile', 'label' => 'Profile'],
    ];

    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
@endphp

<header class="mx-auto flex w-full max-w-6xl items-center gap-4 px-4 pt-4 sm:px-6 sm:pt-6">
    <a href="/dashboard" class="flex shrink-0 items-center gap-2.5">
        <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8">
        <span class="hidden font-display text-lg font-semibold tracking-tight sm:block">{{ _env('APP_NAME', 'Leaf MVC') }}</span>
    </a>

    <nav aria-label="Main" class="mx-auto flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-sidebar">
        @foreach ($links as $link)
            <a href="{{ $link['href'] }}" @if ($currentPath === $link['href']) aria-current="page" @endif
                class="inline-flex h-8 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground aria-[current=page]:bg-foreground aria-[current=page]:text-background">
                {{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
        <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
            class="flex size-9 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
            <span class="sr-only">Account menu</span>
            <span aria-hidden="true">{{ $initial }}</span>
        </button>

        <template x-if="open">
            <div role="menu"
                class="absolute right-0 top-full z-50 mt-2 w-60 rounded-xl border bg-popover p-1.5 text-sm text-popover-foreground shadow-lg">
                <div class="px-2.5 py-2">
                    <p class="truncate font-medium">{{ $user->name }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                </div>

                <div class="-mx-1.5 my-1 h-px bg-border"></div>

                <a role="menuitem" href="/settings/profile"
                    class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent">
                    Profile settings
                </a>
                <a role="menuitem" href="https://leafphp.dev/docs/" target="_blank" rel="noreferrer"
                    class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent">
                    Documentation
                </a>

                <div class="-mx-1.5 my-1 h-px bg-border"></div>

                <form action="/auth/logout" method="post">
                    <button type="submit" role="menuitem"
                        class="flex w-full items-center rounded-md px-2.5 py-2 text-left transition-colors hover:bg-accent">
                        Log out
                    </button>
                </form>
            </div>
        </template>
    </div>
</header>
