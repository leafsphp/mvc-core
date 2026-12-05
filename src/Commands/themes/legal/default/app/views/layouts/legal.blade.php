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
        They are plain on purpose: black, white and grey, set like a document. Change the values here to restyle them.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #ffffff; --text: #111111; --muted: #6b6b6b; --line: #e7e7e7; --box: #fafafa;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #0f0f0f; --text: #ededed; --muted: #9b9b9b; --line: #272727; --box: #161616;
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 24px; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.75; -webkit-font-smoothing: antialiased; }
        h1, h2 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; line-height: 1.15; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        .shell { max-width: 760px; min-height: 100svh; margin: 0 auto; padding: 0 24px; display: flex; flex-direction: column; }

        .bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0; border-bottom: 1px solid var(--line); }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 18px; font-weight: 600; letter-spacing: -0.02em; }
        .brand img { width: 28px; height: 28px; }
        .switch { display: flex; gap: 20px; font-size: 14px; }
        .switch a { padding: 4px 0; color: var(--muted); border-bottom: 1px solid transparent; transition: color .15s; }
        .switch a:hover { color: var(--text); }
        .switch a[aria-current="page"] { color: var(--text); border-bottom-color: var(--text); }

        main { flex: 1; padding: 64px 0 96px; }
        .updated { font-size: 14px; color: var(--muted); }
        h1 { margin-top: 10px; font-size: 44px; font-weight: 600; }
        @media (min-width: 640px) { h1 { font-size: 56px; } }
        .lead { margin-top: 20px; font-size: 19px; line-height: 1.6; color: var(--muted); }

        .contents { margin-top: 48px; padding: 24px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .contents ol { list-style: none; padding: 0; display: grid; gap: 6px 32px; counter-reset: item; font-size: 15px; }
        @media (min-width: 640px) { .contents ol { grid-template-columns: 1fr 1fr; } }
        .contents li { counter-increment: item; }
        .contents a { display: flex; gap: 12px; color: var(--muted); transition: color .15s; }
        .contents a::before { content: counter(item, decimal-leading-zero); font-variant-numeric: tabular-nums; }
        .contents a:hover { color: var(--text); }

        .sections { counter-reset: section; margin-top: 56px; }
        .sections section { counter-increment: section; }
        .sections section + section { margin-top: 48px; }
        .sections h2 { display: flex; gap: 14px; font-size: 24px; font-weight: 600; }
        .sections h2::before { content: counter(section, decimal-leading-zero); color: var(--muted); font-weight: 400; font-variant-numeric: tabular-nums; }
        .sections section > p { margin-top: 12px; font-size: 17px; }
        .sections a { text-decoration: underline; text-underline-offset: 3px; }

        /* A section you still need to write. Remove 'todo' => true from the section once you have. */
        .todo { margin-top: 14px; padding: 16px 18px; border: 1px dashed var(--muted); border-radius: 8px; background: var(--box); }
        .todo strong { display: block; font-size: 12px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: var(--muted); }
        .todo p { margin-top: 6px; font-size: 16px; }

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

            <nav class="switch" aria-label="Legal pages">
                @foreach ($pages as $href => $label)
                    <a href="{{ $href }}" @if ($currentPath === $href) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </header>

        <main>
            <p class="updated">Last updated {{ $updated }}</p>
            <h1>{{ $title }}</h1>
            <p class="lead">{{ $lead }}</p>

            <nav class="contents" aria-label="On this page">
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
                                <strong>To write</strong>
                                <p>{{ $section['text'] }}</p>
                            </div>
                        @else
                            <p>{!! $section['text'] !!}</p>
                        @endif
                    </section>
                @endforeach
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
