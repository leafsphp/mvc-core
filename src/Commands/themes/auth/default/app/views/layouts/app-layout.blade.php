@php
    // 'sidebar' puts the menu down the left side. 'header' puts it in a bar across the top.
    // A page picks one with @extends('layouts.app-layout', ['variant' => 'header']).
    $variant = $variant ?? 'sidebar';

    // Add a page to the menu by adding it to this list. Both variants read it.
    $links = [
        [
            'href' => '/dashboard',
            'label' => 'Dashboard',
            'icon' => '<rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect>',
        ],
        [
            'href' => '/settings/profile',
            'label' => 'Profile',
            'icon' => '<circle cx="12" cy="8" r="4"></circle><path d="M4 20a8 8 0 0 1 16 0"></path>',
        ],
    ];

    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ _env('APP_NAME', 'Leaf MVC') }}</title>
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">

    {{-- Follow the visitor's light or dark setting before the page paints --}}
    <script>
        document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
    </script>

    @vite('css/app.css')

    @alpine
</head>

<body class="bg-sidebar">
    @if ($variant === 'header')
        @include('components.layout.topbar')

        <main class="mx-auto w-full max-w-7xl px-4 pb-24 pt-8 sm:px-6 md:pb-16">
            <h1 class="sr-only">{{ $title }}</h1>

            @yield('content')
        </main>
    @else
        @include('components.layout.sidebar')

        <div class="lg:pl-60">
            <main class="mx-auto w-full max-w-6xl px-4 pb-24 pt-6 sm:px-8 lg:pb-12 lg:pt-10">
                <div class="mb-8 flex items-center justify-between gap-4">
                    <div class="flex min-w-0 items-center gap-3">
                        <a href="/dashboard" class="shrink-0 lg:hidden" aria-label="Dashboard">
                            <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-9">
                        </a>
                        <h1 class="truncate text-3xl font-semibold lg:text-4xl">{{ $title }}</h1>
                    </div>

                    @include('components.layout.account-menu', ['withName' => true])
                </div>

                @yield('content')
            </main>
        </div>
    @endif

    {{-- Phones get the menu as a bar along the bottom, whichever variant is in use --}}
    @include('components.layout.bottom-nav')

    @toastContainer
</body>

</html>
