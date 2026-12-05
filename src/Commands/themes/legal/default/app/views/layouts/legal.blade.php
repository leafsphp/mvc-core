@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

    $pages = [
        '/privacy' => 'Privacy',
        '/terms' => 'Terms',
    ];
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Inter:wght@400..700&display=swap" rel="stylesheet">

    {{--
        The legal pages carry their own styles, so they work in any app, with or without Tailwind.
        They are set to look like the landing page: the same bar, colours and footer.
        The colours match the app theme in app/views/css/app.css. Change them here to restyle these pages.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #ffffff; --text: #120e0b; --muted: #5a524a; --line: #f0ebe4; --hover: #f7f4ef; --link: #c2561f;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #120e0b; --text: #f7f4ef; --muted: #b5aba0; --line: rgba(255, 255, 255, 0.08); --hover: #231d19; --link: #f0955f;
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 88px; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.75; -webkit-font-smoothing: antialiased; }
        h1, h2 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; line-height: 1.15; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        .wrap { width: 100%; max-width: 1152px; margin: 0 auto; padding: 0 16px; }
        @media (min-width: 640px) { .wrap { padding: 0 24px; } }

        .bar { position: sticky; top: 0; z-index: 10; border-bottom: 1px solid var(--line); background: color-mix(in srgb, var(--page) 85%, transparent); backdrop-filter: blur(12px); }
        .bar .wrap { display: flex; align-items: center; gap: 12px; height: 64px; }
        @media (min-width: 640px) { .bar .wrap { gap: 32px; } }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.02em; }
        .brand img { width: 32px; height: 32px; }
        .bar nav { display: flex; gap: 4px; }
        .bar nav a { display: inline-flex; align-items: center; height: 36px; padding: 0 12px; border-radius: 10px; font-size: 14px; font-weight: 500; color: var(--muted); transition: background .15s, color .15s; }
        .bar nav a:hover { background: var(--hover); color: var(--text); }
        .bar nav a[aria-current="page"] { color: var(--text); }
        .home { margin-left: auto; display: none; align-items: center; white-space: nowrap; height: 36px; padding: 0 16px; border-radius: 10px; background: var(--text); color: var(--page); font-size: 14px; font-weight: 600; transition: opacity .15s; }
        .home:hover { opacity: 0.85; }
        @media (min-width: 640px) { .home { display: inline-flex; } }

        .head { border-bottom: 1px solid var(--line); padding: 40px 0 64px; }
        .crumbs { display: flex; gap: 10px; font-size: 15px; color: var(--muted); }
        .crumbs span[aria-hidden] { opacity: 0.5; }
        .head h1 { margin-top: 24px; font-size: 40px; font-weight: 500; }
        @media (min-width: 640px) { .head h1 { font-size: 56px; } }

        main { padding: 64px 0 112px; }
        .updated { display: inline-flex; align-items: center; height: 40px; padding: 0 16px; border: 1px solid var(--line); border-radius: 10px; font-size: 15px; }
        .text { max-width: 56rem; }
        .lead { margin-top: 32px; font-size: 18px; }
        .sections section { margin-top: 48px; }
        .sections h2 { font-size: 26px; font-weight: 500; }
        .sections section > p { margin-top: 12px; font-size: 17px; color: var(--muted); }
        .sections a { color: var(--link); text-decoration: underline; text-underline-offset: 3px; }

        /* A section you still need to write. Remove 'todo' => true from the section once you have. */
        .todo { margin-top: 14px; padding: 16px 18px; border: 1px dashed var(--muted); border-radius: 10px; }
        .todo strong { display: block; font-size: 12px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: var(--muted); }
        .todo p { margin-top: 6px; font-size: 16px; }

        footer { border-top: 1px solid var(--line); }
        footer .wrap { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px 24px; padding-top: 32px; padding-bottom: 32px; font-size: 14px; color: var(--muted); }
        footer .brand { font-size: 16px; color: var(--text); }
        footer .brand img { width: 24px; height: 24px; }
        footer nav { display: flex; gap: 24px; }
        footer a:hover { color: var(--text); }
    </style>
</head>

<body>
    <header class="bar">
        <div class="wrap">
            <a class="brand" href="/">
                <img src="https://leafphp.dev/logo-circle.png" alt="">
                <span>{{ $appName }}</span>
            </a>

            <nav aria-label="Legal pages">
                @foreach ($pages as $href => $label)
                    <a href="{{ $href }}" @if ($currentPath === $href) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            <a class="home" href="/">Back to home</a>
        </div>
    </header>

    <div class="head">
        <div class="wrap">
            <p class="crumbs">
                <span>Legal</span>
                <span aria-hidden="true">/</span>
                <span>{{ $title }}</span>
            </p>
            <h1>{{ $title }}</h1>
        </div>
    </div>

    <main>
        <div class="wrap">
            <p class="updated">Last updated {{ $updated }}</p>

            <div class="text">
                <p class="lead">{{ $lead }}</p>

                <div class="sections">
                    @foreach ($sections as $section)
                        <section id="{{ $section['id'] }}">
                            <h2>{{ $section['title'] }}</h2>

                            @if ($section['todo'] ?? false)
                                <div class="todo">
                                    <strong>To write</strong>
                                    <p>{{ $section['text'] }}</p>
                                </div>
                            @else
                                <p>{!! $section['text'] !!}</p>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="wrap">
            <a class="brand" href="/">
                <img src="https://leafphp.dev/logo-circle.png" alt="">
                <span>{{ $appName }}</span>
            </a>
            <nav aria-label="Legal">
                <a href="/privacy">Privacy</a>
                <a href="/terms">Terms</a>
            </nav>
            <span>&copy; {{ date('Y') }} {{ $appName }}</span>
        </div>
    </footer>
</body>

</html>
