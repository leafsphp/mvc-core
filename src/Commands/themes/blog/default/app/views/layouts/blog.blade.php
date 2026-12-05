@php
    $appName = _env('APP_NAME', 'Leaf MVC');
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Blog' }} - {{ $appName }}</title>
    @if ($description ?? null)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Inter:wght@400..700&display=swap" rel="stylesheet">

    {{--
        The blog carries its own styles, so it works in any app, with or without Tailwind.
        The colours match the app theme in app/views/css/app.css. Change them here to restyle the blog.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #fbf7f1; --card: #ffffff; --text: #120e0b; --muted: #5a524a; --line: #e4ddd3;
            --flame: #e8753a; --link: #c2561f; --tint: rgba(232, 117, 58, 0.1); --ink: #120e0b; --on-ink: #f7f4ef;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #1a1613; --card: rgba(255, 255, 255, 0.04); --text: #f7f4ef; --muted: #b5aba0; --line: rgba(255, 255, 255, 0.08);
                --link: #f0955f; --tint: rgba(232, 117, 58, 0.14); --ink: #120e0b;
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.025em; line-height: 1.15; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        .shell { max-width: 760px; min-height: 100svh; margin: 0 auto; padding: 0 24px; display: flex; flex-direction: column; }
        main { flex: 1; padding: 40px 0 72px; }

        .bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0; }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.025em; }
        .brand img { width: 32px; height: 32px; }
        .bar nav a { display: inline-flex; align-items: center; height: 36px; padding: 0 12px; border-radius: 10px; font-size: 14px; font-weight: 500; color: var(--muted); transition: background .15s, color .15s; }
        .bar nav a:hover { background: var(--tint); color: var(--text); }

        .muted { color: var(--muted); }
        .small { font-size: 14px; }
        .lead { margin-top: 12px; font-size: 18px; color: var(--muted); }
        .title { font-size: 48px; font-weight: 600; line-height: 1; }
        @media (min-width: 640px) { .title { font-size: 60px; } }

        .posts { list-style: none; padding: 0; margin-top: 48px; display: grid; gap: 16px; }
        .post { display: block; padding: 28px; border: 1px solid var(--line); border-radius: 18px; background: var(--card); transition: border-color .15s; }
        .post:hover { border-color: var(--flame); }
        .post h2 { margin-top: 8px; font-size: 24px; font-weight: 600; }
        .post p { margin-top: 8px; color: var(--muted); }
        .post .more { display: inline-flex; align-items: center; gap: 6px; margin-top: 20px; font-size: 14px; font-weight: 600; color: var(--link); }
        .post .more svg { transition: transform .15s; }
        .post:hover .more svg { transform: translateX(3px); }
        .empty { margin-top: 48px; padding: 40px 28px; border: 1px dashed var(--line); border-radius: 18px; text-align: center; color: var(--muted); }

        .back { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 500; color: var(--muted); transition: color .15s; }
        .back:hover { color: var(--text); }
        .article-head { margin-top: 24px; padding: 32px 28px; border-radius: 18px; background: var(--tint); }
        @media (min-width: 640px) { .article-head { padding: 44px 40px; } }
        .article-head .meta { display: flex; flex-wrap: wrap; gap: 8px; font-size: 14px; font-weight: 500; color: var(--link); }
        .article-head .title { margin-top: 14px; font-size: 36px; line-height: 1.1; }
        @media (min-width: 640px) { .article-head .title { font-size: 48px; } }

        .content { margin-top: 40px; padding: 0 4px; font-size: 18px; line-height: 1.75; }
        @media (min-width: 640px) { .content { padding: 0 40px; } }
        .content > * + * { margin-top: 20px; }
        .content h2 { margin-top: 44px; font-size: 30px; font-weight: 600; }
        .content h3 { margin-top: 36px; font-size: 20px; font-weight: 600; }
        .content a { color: var(--link); text-decoration: underline; text-underline-offset: 3px; }
        .content ul, .content ol { padding-left: 24px; }
        .content li + li { margin-top: 6px; }
        .content img { max-width: 100%; height: auto; border-radius: 14px; }
        .content blockquote { padding-left: 20px; border-left: 3px solid var(--flame); color: var(--muted); }
        .content hr { border: 0; border-top: 1px solid var(--line); margin: 40px 0; }
        .content code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.86em; background: var(--tint); color: var(--link); padding: 2px 6px; border-radius: 6px; }
        .content pre { background: var(--ink); color: var(--on-ink); padding: 20px 22px; border-radius: 14px; border: 1px solid var(--line); overflow-x: auto; font-size: 14px; line-height: 1.7; }
        .content pre code { background: none; color: inherit; padding: 0; font-size: inherit; }

        .neighbours { display: grid; gap: 16px; margin-top: 64px; padding-top: 32px; border-top: 1px solid var(--line); }
        @media (min-width: 640px) { .neighbours { grid-template-columns: 1fr 1fr; } }
        .neighbour { display: grid; gap: 4px; padding: 20px 22px; border: 1px solid var(--line); border-radius: 14px; background: var(--card); transition: border-color .15s; }
        .neighbour:hover { border-color: var(--flame); }
        .neighbour strong { font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.025em; line-height: 1.3; }
        @media (min-width: 640px) { .neighbour.next { grid-column: 2; text-align: right; } }

        footer { padding: 24px 0; border-top: 1px solid var(--line); font-size: 14px; color: var(--muted); }
    </style>
</head>

<body>
    <div class="shell">
        <header class="bar">
            <a class="brand" href="/">
                <img src="https://leafphp.dev/logo-circle.png" alt="">
                <span>{{ $appName }}</span>
            </a>
            <nav aria-label="Main">
                <a href="/blog">Blog</a>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer>&copy; {{ date('Y') }} {{ $appName }}</footer>
    </div>
</body>

</html>
