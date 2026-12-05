@php
    $appName = _env('APP_NAME', 'Leaf MVC');

    // The sign-in links only show when the auth scaffold is installed
    $hasAuth = function_exists('auth') && is_file(AppPaths('routes') . '/_auth.php');
    $signedIn = $hasAuth && auth()->user();
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? $appName }}</title>
    @if ($description ?? null)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">

    {{-- Follow the visitor's light or dark setting before the page paints --}}
    <script>
        document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
    </script>

    @vite('css/app.css')

    @alpine
</head>

<body>
    @include('components.layout.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.layout.footer')
</body>

</html>
