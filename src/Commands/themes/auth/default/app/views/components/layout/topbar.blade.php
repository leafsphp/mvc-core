{{-- The 'header' variant: logo, a pill-shaped menu and the account button --}}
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

    @include('components.layout.account-menu')
</header>
