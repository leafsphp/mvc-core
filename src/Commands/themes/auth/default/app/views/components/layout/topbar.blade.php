{{-- The 'header' variant: logo, the menu and the account button in a bar that stays at the top --}}
<header class="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center gap-8 px-4 sm:px-6">
        <a href="/dashboard" class="flex shrink-0 items-center gap-2.5">
            <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8">
            <span class="font-display text-xl font-semibold tracking-tight">{{ _env('APP_NAME', 'Leaf MVC') }}</span>
        </a>

        <nav aria-label="Main" class="hidden h-full items-stretch gap-1 md:flex">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" @if ($currentPath === $link['href']) aria-current="page" @endif
                    class="group relative flex items-center gap-2 px-3 text-sm font-medium text-muted-foreground transition-colors after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-t-full after:bg-transparent hover:text-foreground aria-[current=page]:text-foreground aria-[current=page]:after:bg-primary">
                    <svg class="size-4 shrink-0 group-aria-[current=page]:text-link" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        {!! $link['icon'] !!}
                    </svg>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-2">
            <a href="https://leafphp.dev/docs/" target="_blank" rel="noreferrer"
                class="hidden h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex">
                Docs
            </a>

            @include('components.layout.account-menu')
        </div>
    </div>
</header>
