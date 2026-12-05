@php
    // 'sidebar' puts the menu in a panel on the left, 'header' puts it in a bar across the top.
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

<body class="bg-sidebar dark:bg-background">
    @if ($variant === 'header')
        @include('components.layout.topbar')

        <main class="mx-auto w-full max-w-6xl px-4 pb-16 pt-4 sm:px-6 sm:pt-8">
            @yield('content')
        </main>
    @else
        {{-- Small screens have no room for a side panel, so they get the top bar --}}
        <div class="lg:hidden">
            @include('components.layout.topbar')
        </div>

        <div class="mx-auto flex w-full max-w-7xl gap-4 px-4 pb-16 pt-4 sm:px-6 sm:pt-8 lg:pb-6 lg:pt-6">
            @include('components.layout.sidebar')

            <main class="min-w-0 flex-1">
                @yield('content')
            </main>
        </div>
    @endif

    @toastContainer
</body>

</html>
