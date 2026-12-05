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
    @include('components.layout.topbar')

    <main class="mx-auto w-full max-w-6xl px-4 pb-16 pt-4 sm:px-6 sm:pt-8">
        @yield('content')
    </main>

    @toastContainer
</body>

</html>
