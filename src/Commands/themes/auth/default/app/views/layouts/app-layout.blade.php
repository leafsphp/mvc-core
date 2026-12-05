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

<body>
    {{-- The sidebar is a slim rail of icons that opens to show labels. The choice is remembered. --}}
    <div class="flex min-h-svh flex-col" x-data="{ expanded: localStorage.getItem('sidebar') === 'open' }"
        x-init="$watch('expanded', (value) => localStorage.setItem('sidebar', value ? 'open' : 'closed'))">
        @include('components.layout.topbar')

        <div class="flex flex-1">
            @include('components.layout.sidebar')

            <main class="min-w-0 flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @toastContainer
</body>

</html>
