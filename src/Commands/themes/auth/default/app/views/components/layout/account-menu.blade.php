@php
    $user = auth()->user();
    $initial = strtoupper(substr($user->name ?? '?', 0, 1));
@endphp

<div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
    <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
        class="flex size-8 items-center justify-center rounded-full bg-primary text-[13px] font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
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
