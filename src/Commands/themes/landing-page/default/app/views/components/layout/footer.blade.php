<footer class="border-t">
    <div
        class="mx-auto flex w-full max-w-6xl flex-col gap-6 px-4 py-10 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <a href="/" class="flex items-center gap-2.5 text-foreground">
            <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-6">
            <span class="font-display text-base font-semibold tracking-tight">{{ $appName }}</span>
        </a>

        <nav aria-label="Footer" class="flex flex-wrap gap-x-6 gap-y-2">
            <a href="/#features" class="transition-colors hover:text-foreground">Features</a>
            <a href="/pricing" class="transition-colors hover:text-foreground">Pricing</a>
            <a href="/#faq" class="transition-colors hover:text-foreground">FAQ</a>
        </nav>

        <p>&copy; {{ date('Y') }} {{ $appName }}</p>
    </div>
</footer>
