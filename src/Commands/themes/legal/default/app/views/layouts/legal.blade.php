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
        The colours match the app theme in app/views/css/app.css. Change them here to restyle these pages.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #fbf7f1; --card: #ffffff; --text: #120e0b; --muted: #5a524a; --line: #e4ddd3;
            --flame: #e8753a; --link: #c2561f; --tint: rgba(232, 117, 58, 0.1);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #1a1613; --card: rgba(255, 255, 255, 0.04); --text: #f7f4ef; --muted: #b5aba0; --line: rgba(255, 255, 255, 0.1);
                --link: #f0955f; --tint: rgba(232, 117, 58, 0.14);
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 24px; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.7; -webkit-font-smoothing: antialiased; }
        h1, h2 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; line-height: 1.15; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        .shell { max-width: 1040px; min-height: 100svh; margin: 0 auto; padding: 0 24px; display: flex; flex-direction: column; }

        .bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0; }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.02em; }
        .brand img { width: 32px; height: 32px; }
        .tabs { display: flex; gap: 4px; padding: 4px; border: 1px solid var(--line); border-radius: 999px; background: var(--card); }
        .tabs a { display: inline-flex; align-items: center; height: 32px; padding: 0 14px; border-radius: 999px; font-size: 14px; font-weight: 500; color: var(--muted); transition: color .15s; }
        .tabs a:hover { color: var(--text); }
        .tabs a[aria-current="page"] { background: var(--text); color: var(--page); }

        main { flex: 1; padding: 16px 0 72px; }
        .head { padding: 32px 28px; border-radius: 18px; background: var(--tint); }
        @media (min-width: 640px) { .head { padding: 48px 44px; } }
        .head .meta { font-size: 14px; font-weight: 500; color: var(--link); }
        .head h1 { margin-top: 12px; font-size: 40px; font-weight: 600; }
        @media (min-width: 640px) { .head h1 { font-size: 56px; } }
        .head .lead { margin-top: 14px; max-width: 36rem; font-size: 18px; color: var(--muted); }

        .body { display: grid; gap: 32px; margin-top: 40px; }
        @media (min-width: 900px) { .body { grid-template-columns: 220px minmax(0, 1fr); gap: 56px; padding: 0 44px; } }
        .contents { font-size: 14px; }
        @media (min-width: 900px) { .contents { position: sticky; top: 24px; align-self: start; } }
        .contents p { font-weight: 600; }
        .contents ol { list-style: none; padding: 0; margin-top: 10px; display: grid; gap: 2px; }
        .contents a { display: block; padding: 5px 0; color: var(--muted); transition: color .15s; }
        .contents a:hover { color: var(--link); }

        .sections section + section { margin-top: 40px; padding-top: 40px; border-top: 1px solid var(--line); }
        .sections h2 { font-size: 26px; font-weight: 600; }
        .sections section > p { margin-top: 12px; font-size: 17px; }
        .sections a { color: var(--link); text-decoration: underline; text-underline-offset: 3px; }

        /* A section you still need to write. Remove 'todo' => true from the section once you have. */
        .todo { margin-top: 14px; padding: 18px 20px; border: 1px dashed var(--flame); border-radius: 14px; background: var(--tint); }
        .todo strong { display: block; font-size: 13px; font-weight: 600; letter-spacing: 0.02em; color: var(--link); }
        .todo p { margin-top: 4px; font-size: 16px; color: var(--muted); }

        footer { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 24px; padding: 24px 0; border-top: 1px solid var(--line); font-size: 14px; color: var(--muted); }
        footer nav { display: flex; gap: 20px; }
        footer a:hover { color: var(--text); }
    </style>
</head>

<body>
    <div class="shell">
        <header class="bar">
            <a class="brand" href="/">
                <img src="https://leafphp.dev/logo-circle.png" alt="">
                <span>{{ $appName }}</span>
            </a>

            <nav class="tabs" aria-label="Legal pages">
                @foreach ($pages as $href => $label)
                    <a href="{{ $href }}" @if ($currentPath === $href) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </header>

        <main>
            <header class="head">
                <p class="meta">Last updated {{ $updated }}</p>
                <h1>{{ $title }}</h1>
                <p class="lead">{{ $lead }}</p>
            </header>

            <div class="body">
                <nav class="contents" aria-label="On this page">
                    <p>On this page</p>
                    <ol>
                        @foreach ($sections as $section)
                            <li><a href="#{{ $section['id'] }}">{{ $section['title'] }}</a></li>
                        @endforeach
                    </ol>
                </nav>

                <div class="sections">
                    @foreach ($sections as $section)
                        <section id="{{ $section['id'] }}">
                            <h2>{{ $section['title'] }}</h2>

                            @if ($section['todo'] ?? false)
                                <div class="todo">
                                    <strong>Write this section</strong>
                                    <p>{{ $section['text'] }}</p>
                                </div>
                            @else
                                <p>{!! $section['text'] !!}</p>
                            @endif
                        </section>
                    @endforeach
                </div>
            </div>
        </main>

        <footer>
            <span>&copy; {{ date('Y') }} {{ $appName }}</span>
            <nav aria-label="Legal">
                <a href="/privacy">Privacy</a>
                <a href="/terms">Terms</a>
            </nav>
        </footer>
    </div>
</body>

</html>
