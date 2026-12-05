@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    $contactEmail = _env('CONTACT_EMAIL', _env('MAIL_SENDER_EMAIL'));
    $errors = $errors ?? [];
    $old = $old ?? [];

    // validation can hand back one message or a list of them per field
    $firstError = function ($field) use ($errors) {
        $error = $errors[$field] ?? null;
        $message = is_array($error) ? ($error[0] ?? null) : $error;

        // messages name the field as it is written in the form: "First_name" reads better as "First name"
        return $message ? str_replace('_', ' ', $message) : null;
    };
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Inter:wght@400..700&display=swap" rel="stylesheet">

    {{--
        This page carries its own styles, so it works in any app, with or without Tailwind.
        The colours match the app theme in app/views/css/app.css. Change them here to restyle the page.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #fbf7f1; --card: #ffffff; --field: #ffffff; --text: #120e0b; --muted: #5a524a; --line: #e4ddd3;
            --flame: #e8753a; --flame-hover: #d4652e; --on-flame: #120e0b; --link: #c2561f; --tint: rgba(232, 117, 58, 0.1);
            --danger: #c23a27; --success: #23704a; --success-tint: rgba(35, 112, 74, 0.1);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #1a1613; --card: rgba(255, 255, 255, 0.04); --field: rgba(255, 255, 255, 0.04); --text: #f7f4ef; --muted: #b5aba0; --line: rgba(255, 255, 255, 0.12);
                --link: #f0955f; --tint: rgba(232, 117, 58, 0.14); --danger: #ea6f5c; --success: #8fd3b6; --success-tint: rgba(143, 211, 182, 0.12);
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        h1, h2 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.025em; line-height: 1.15; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        .shell { max-width: 1040px; min-height: 100svh; margin: 0 auto; padding: 0 24px; display: flex; flex-direction: column; }
        .bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0; }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.025em; }
        .brand img { width: 32px; height: 32px; }
        main { flex: 1; display: grid; gap: 16px; align-content: center; padding: 24px 0 64px; }
        @media (min-width: 900px) { main { grid-template-columns: 5fr 6fr; } }

        .intro { display: flex; flex-direction: column; justify-content: space-between; gap: 48px; padding: 28px; border-radius: 18px; background: var(--tint); }
        @media (min-width: 640px) { .intro { padding: 40px; } }
        .title { font-size: 48px; font-weight: 600; line-height: 1; }
        @media (min-width: 640px) { .title { font-size: 60px; } }
        .lead { margin-top: 16px; max-width: 24rem; font-size: 18px; color: var(--muted); }
        .direct span { display: block; font-size: 14px; font-weight: 500; color: var(--link); }
        .direct a { display: inline-flex; align-items: center; gap: 8px; margin-top: 6px; font-family: "Bricolage Grotesque", sans-serif; font-size: 24px; font-weight: 600; letter-spacing: -0.025em; overflow-wrap: anywhere; }
        .direct a svg { flex-shrink: 0; transition: transform .15s; }
        .direct a:hover svg { transform: translate(2px, -2px); }

        .card { padding: 28px; border: 1px solid var(--line); border-radius: 18px; background: var(--card); }
        @media (min-width: 640px) { .card { padding: 36px; } }
        form { display: grid; gap: 20px; }
        .row { display: grid; gap: 20px; }
        @media (min-width: 640px) { .row { grid-template-columns: 1fr 1fr; } }
        .field { display: grid; gap: 8px; align-content: start; }
        label { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; font-size: 14px; font-weight: 500; }
        .optional { font-size: 14px; font-weight: 400; color: var(--muted); }
        input, textarea { width: 100%; padding: 0 12px; border: 1px solid var(--line); border-radius: 10px; background: var(--field); color: var(--text); font: inherit; font-size: 14px; transition: border-color .15s; }
        input { height: 46px; }
        textarea { min-height: 140px; padding: 12px; resize: vertical; }
        input:hover, textarea:hover { border-color: var(--muted); }
        input:focus-visible, textarea:focus-visible { border-color: var(--flame); outline: 2px solid var(--tint); outline-offset: 0; }
        input[aria-invalid="true"], textarea[aria-invalid="true"] { border-color: var(--danger); }
        .error { font-size: 14px; color: var(--danger); }
        .hint { font-size: 14px; color: var(--muted); }
        .actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding-top: 4px; }
        .button { display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 22px; border: 0; border-radius: 10px; background: var(--flame); color: var(--on-flame); font: inherit; font-size: 14px; font-weight: 600; cursor: pointer; transition: background .15s; }
        .button:hover { background: var(--flame-hover); }
        .button:focus-visible { outline: 2px solid var(--link); outline-offset: 2px; }
        .button.quiet { background: transparent; color: var(--text); border: 1px solid var(--line); }
        .button.quiet:hover { background: var(--tint); }

        .card:has(.sent) { display: grid; align-content: center; }
        .sent { text-align: center; padding: 20px 0; }
        .sent .tick { display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 999px; background: var(--success-tint); color: var(--success); }
        .sent h2 { margin-top: 20px; font-size: 30px; font-weight: 600; }
        .sent p { margin: 8px auto 24px; max-width: 22rem; color: var(--muted); }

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
        </header>

        <main>
            <section class="intro">
                <div>
                    <h1 class="title">Talk to our team</h1>
                    <p class="lead">Tell us about your company and what you need, and the right person will write back.</p>
                </div>

                @if ($contactEmail)
                    <p class="direct">
                        <span>Or write to us directly</span>
                        <a href="mailto:{{ $contactEmail }}">
                            {{ $contactEmail }}
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7"></path>
                                <path d="M8 7h9v9"></path>
                            </svg>
                        </a>
                    </p>
                @endif
            </section>

            <section class="card">
                @if ($sent)
                    <div class="sent" role="status">
                        <span class="tick">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                        </span>
                        <h2>Message sent</h2>
                        <p>Thanks for writing. We will reply to the email address you gave us.</p>
                        <a class="button quiet" href="/contact">Send another message</a>
                    </div>
                @else
                    <form method="POST" action="/contact">
                        <div class="row">
                            <div class="field">
                                <label for="first_name">First name</label>
                                <input id="first_name" name="first_name" value="{{ $old['first_name'] ?? '' }}" autocomplete="given-name"
                                    placeholder="Ada" required
                                    @if ($firstError('first_name')) aria-invalid="true" aria-describedby="first_name-error" @endif>
                                @if ($firstError('first_name'))
                                    <p class="error" id="first_name-error">{{ $firstError('first_name') }}</p>
                                @endif
                            </div>

                            <div class="field">
                                <label for="last_name">Last name</label>
                                <input id="last_name" name="last_name" value="{{ $old['last_name'] ?? '' }}" autocomplete="family-name"
                                    placeholder="Mensah" required
                                    @if ($firstError('last_name')) aria-invalid="true" aria-describedby="last_name-error" @endif>
                                @if ($firstError('last_name'))
                                    <p class="error" id="last_name-error">{{ $firstError('last_name') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="field">
                            <label for="email">Work email</label>
                            <input id="email" name="email" type="email" value="{{ $old['email'] ?? '' }}" autocomplete="email"
                                placeholder="ada@example.com" required
                                @if ($firstError('email')) aria-invalid="true" aria-describedby="email-error" @endif>
                            @if ($firstError('email'))
                                <p class="error" id="email-error">{{ $firstError('email') }}</p>
                            @endif
                        </div>

                        <div class="row">
                            <div class="field">
                                <label for="job_title">Job title <span class="optional">Optional</span></label>
                                <input id="job_title" name="job_title" value="{{ $old['job_title'] ?? '' }}" autocomplete="organization-title"
                                    placeholder="Head of Engineering"
                                    @if ($firstError('job_title')) aria-invalid="true" aria-describedby="job_title-error" @endif>
                                @if ($firstError('job_title'))
                                    <p class="error" id="job_title-error">{{ $firstError('job_title') }}</p>
                                @endif
                            </div>

                            <div class="field">
                                <label for="company">Company</label>
                                <input id="company" name="company" value="{{ $old['company'] ?? '' }}" autocomplete="organization"
                                    placeholder="Example Ltd" required
                                    @if ($firstError('company')) aria-invalid="true" aria-describedby="company-error" @endif>
                                @if ($firstError('company'))
                                    <p class="error" id="company-error">{{ $firstError('company') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="field">
                            <label for="message">How can we help?</label>
                            <textarea id="message" name="message" placeholder="Tell us what you are working on and what you need." required
                                @if ($firstError('message')) aria-invalid="true" aria-describedby="message-error" @endif>{{ $old['message'] ?? '' }}</textarea>
                            @if ($firstError('message'))
                                <p class="error" id="message-error">{{ $firstError('message') }}</p>
                            @else
                                <p class="hint">At least 10 characters.</p>
                            @endif
                        </div>

                        <div class="actions">
                            <p class="hint">We reply to the email you give us.</p>
                            <button class="button" type="submit">Send message</button>
                        </div>
                    </form>
                @endif
            </section>
        </main>

        <footer>&copy; {{ date('Y') }} {{ $appName }}</footer>
    </div>
</body>

</html>
