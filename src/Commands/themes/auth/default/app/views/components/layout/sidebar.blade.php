@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? '?', 0, 1));
@endphp

<aside
    class="sticky top-6 hidden h-[calc(100svh-3rem)] w-60 shrink-0 flex-col rounded-xl border bg-card p-3 dark:bg-sidebar lg:flex">
    <a href="/dashboard" class="flex items-center gap-2.5 px-2 py-2">
        <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8">
        <span class="truncate font-display text-lg font-semibold tracking-tight">{{ _env('APP_NAME', 'Leaf MVC') }}</span>
    </a>

    <nav aria-label="Main" class="mt-6 grid gap-1">
        @foreach ($links as $link)
            <a href="{{ $link['href'] }}" @if ($currentPath === $link['href']) aria-current="page" @endif
                class="flex h-9 items-center gap-3 rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground aria-[current=page]:bg-foreground aria-[current=page]:text-background">
                <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    {!! $link['icon'] !!}
                </svg>
                {{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="relative mt-auto" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
        <template x-if="open">
            <div role="menu"
                class="absolute inset-x-0 bottom-full z-50 mb-2 rounded-xl border bg-popover p-1.5 text-sm text-popover-foreground shadow-lg">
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

        <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
            class="flex w-full items-center gap-3 rounded-md p-2 text-left transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-ring">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground"
                aria-hidden="true">{{ $initial }}</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-medium">{{ $user->name }}</span>
                <span class="block truncate text-xs text-muted-foreground">{{ $user->email }}</span>
            </span>
            <svg class="size-4 shrink-0 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m7 15 5 5 5-5"></path>
                <path d="m7 9 5-5 5 5"></path>
            </svg>
        </button>
    </div>
</aside>
