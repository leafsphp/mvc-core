<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sign in' }} - {{ _env('APP_NAME', 'Leaf MVC') }}</title>
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">

    {{-- Follow the visitor's light or dark setting before the page paints --}}
    <script>
        document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
    </script>

    @vite('css/app.css')
</head>

<body>
    <div class="grid min-h-svh lg:grid-cols-[minmax(0,36rem)_1fr]">
        <main class="flex flex-col px-6 py-6 sm:px-10 lg:border-r">
            <a href="/" class="inline-flex items-center gap-2.5 self-start">
                <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-7">
                <span class="font-display text-lg font-semibold tracking-tight">{{ _env('APP_NAME', 'Leaf MVC') }}</span>
            </a>

            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-12">
                <h1 class="text-3xl font-semibold">{{ $heading ?? 'Welcome back' }}</h1>
                <p class="mt-2 text-sm text-muted-foreground">{{ $description ?? '' }}</p>

                <div class="mt-8">
                    @yield('content')
                </div>
            </div>
        </main>

        {{-- The side panel. Put your own message, artwork or a customer quote here. --}}
        <aside class="hidden flex-col bg-sidebar px-10 py-6 lg:flex">
            <div class="flex justify-end">
                <a href="https://leafphp.dev/docs/auth/" target="_blank" rel="noreferrer"
                    class="inline-flex h-8 items-center gap-2 rounded-md border bg-background px-3 text-[13px] font-medium text-muted-foreground transition-colors hover:text-foreground">
                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 7v14"></path>
                        <path
                            d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                        </path>
                    </svg>
                    Documentation
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center">
                <div class="max-w-lg">
                    <p class="font-display text-3xl font-medium leading-snug tracking-tight text-balance">
                        Your sign-in and sign-up pages are wired to Leaf Auth.
                    </p>
                    <p class="mt-5 text-sm text-muted-foreground">
                        This panel is yours to fill. Edit it in
                        <code class="whitespace-nowrap rounded-sm border bg-background px-1.5 py-0.5 font-mono text-xs text-foreground">app/views/layouts/auth.blade.php</code>
                    </p>
                </div>
            </div>
        </aside>
    </div>
</body>

</html>
