@php
    // The links in the middle of the bar. Add a page by adding it to this list.
    $links = [
        ['href' => '/#features', 'label' => 'Features'],
        ['href' => '/#customers', 'label' => 'Customers'],
        ['href' => '/pricing', 'label' => 'Pricing'],
    ];
@endphp

<header class="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
    <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-8 px-4 sm:px-6">
        <a href="/" class="flex shrink-0 items-center gap-2.5">
            <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8">
            <span class="font-display text-xl font-semibold tracking-tight">{{ $appName }}</span>
        </a>

        <nav aria-label="Main" class="hidden items-center gap-1 md:flex">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}"
                    class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="ml-auto flex items-center gap-2">
            @if ($signedIn)
                <a href="/dashboard"
                    class="inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85">
                    Dashboard
                </a>
            @elseif ($hasAuth)
                <a href="/auth/login"
                    class="hidden h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex">
                    Log in
                </a>
                <a href="/auth/register"
                    class="inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85">
                    Get started
                </a>
            @else
                <a href="/pricing"
                    class="inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85">
                    See pricing
                </a>
            @endif
        </div>
    </div>
</header>
