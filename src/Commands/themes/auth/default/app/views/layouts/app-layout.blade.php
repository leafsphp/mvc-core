@php
    // 'sidebar' puts a bar across the top and the menu down the left side.
    // 'header' puts the menu in a pill across the top and has no side menu.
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

    {{-- Before the page paints: follow the visitor's light or dark setting, and keep the side menu as they left it --}}
    <script>
        document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('sidebar-closed', localStorage.getItem('sidebar') === 'closed');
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
        <div class="flex min-h-svh flex-col">
            @include('components.layout.appbar')

            <div class="flex flex-1">
                @include('components.layout.sidebar')

                <main class="min-w-0 flex-1">
                    <div class="mx-auto w-full max-w-6xl px-4 py-6 sm:px-8 sm:py-10">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    @endif

    @toastContainer
</body>

</html>
