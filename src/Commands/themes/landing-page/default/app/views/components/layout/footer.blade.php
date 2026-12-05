@php
    // The link columns. Remove a link if your app does not have that page.
    $columns = [
        'Product' => [
            ['href' => '/#features', 'label' => 'Features'],
            ['href' => '/#customers', 'label' => 'Customers'],
            ['href' => '/pricing', 'label' => 'Pricing'],
        ],
        'Resources' => [
            ['href' => '/blog', 'label' => 'Blog'],
            ['href' => '/contact', 'label' => 'Contact'],
        ],
        'Legal' => [
            ['href' => '/privacy', 'label' => 'Privacy'],
            ['href' => '/terms', 'label' => 'Terms'],
        ],
    ];
@endphp

<footer class="border-t">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
        <p class="border-b py-6 text-center text-sm text-muted-foreground">
            <span class="font-medium text-foreground">Add a line that builds trust.</span>
            Say where data is kept or who stands behind the product.
            <a href="/privacy" class="font-medium text-link underline-offset-4 hover:underline">Privacy</a>
        </p>

        <div class="grid gap-12 py-14 md:grid-cols-[2fr_3fr]">
            <div>
                <a href="/" class="flex items-center gap-2.5">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8">
                    <span class="font-display text-xl font-semibold tracking-tight">{{ $appName }}</span>
                </a>
                <p class="mt-4 max-w-xs text-sm text-muted-foreground">
                    Repeat your one-line description here, for visitors who scroll to the bottom first.
                </p>
            </div>

            <nav aria-label="Footer" class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3">
                @foreach ($columns as $heading => $links)
                    <div>
                        <p class="font-medium">{{ $heading }}</p>
                        <ul class="mt-4 grid gap-3">
                            @foreach ($links as $link)
                                <li>
                                    <a href="{{ $link['href'] }}"
                                        class="text-muted-foreground transition-colors hover:text-foreground">{{ $link['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </div>

        <p class="border-t py-6 text-sm text-muted-foreground">&copy; {{ date('Y') }} {{ $appName }}</p>
    </div>
</footer>
