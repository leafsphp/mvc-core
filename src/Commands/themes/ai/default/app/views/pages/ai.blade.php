@php
    $appName = _env('APP_NAME', 'Leaf MVC');

    // Starter questions shown before the first message. Change them to fit your product.
    $starters = [
        'What can you help me with?',
        'Explain how routing works in Leaf',
        'Write a welcome email for new users',
    ];
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Inter:wght@400..700&display=swap" rel="stylesheet">

    {{--
        The chat page carries its own styles, so it works in any app, with or without Tailwind.
        The colours match the app theme in app/views/css/app.css. Change them here to restyle the chat.
    --}}
    <style>
        :root {
            color-scheme: light;
            --page: #fbf7f1; --card: #ffffff; --text: #120e0b; --muted: #5a524a; --line: #e4ddd3;
            --flame: #e8753a; --flame-hover: #d4652e; --tint: rgba(232, 117, 58, 0.1); --ink: #120e0b; --on-ink: #f7f4ef;
            --danger: #c23a27; --danger-tint: rgba(194, 58, 39, 0.08);
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --page: #1a1613; --card: #231d19; --text: #f7f4ef; --muted: #b5aba0; --line: rgba(255, 255, 255, 0.1);
                --tint: rgba(232, 117, 58, 0.14); --ink: #f7f4ef; --on-ink: #120e0b;
                --danger: #ea6f5c; --danger-tint: rgba(234, 111, 92, 0.1);
            }
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; }
        body { background: var(--page); color: var(--text); font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 16px; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        h1 { font-family: "Bricolage Grotesque", ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.025em; line-height: 1.1; text-wrap: balance; }
        p { text-wrap: pretty; }
        a { color: inherit; text-decoration: none; }
        button { font: inherit; color: inherit; cursor: pointer; }
        .shell { max-width: 760px; height: 100svh; margin: 0 auto; padding: 0 24px; display: flex; flex-direction: column; }

        .bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 24px 0 16px; }
        .brand { display: flex; align-items: center; gap: 10px; font-family: "Bricolage Grotesque", sans-serif; font-size: 20px; font-weight: 600; letter-spacing: -0.025em; }
        .brand img { width: 32px; height: 32px; }
        .new { display: inline-flex; align-items: center; gap: 8px; height: 36px; padding: 0 14px; border: 1px solid var(--line); border-radius: 10px; background: var(--card); font-size: 14px; font-weight: 500; transition: border-color .15s; }
        .new:hover { border-color: var(--muted); }
        .new[hidden] { display: none; }

        .log { flex: 1; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; padding: 16px 0 24px; }

        .welcome { margin: auto 0; padding: 24px 0; }
        .welcome h1 { font-size: 36px; font-weight: 600; }
        @media (min-width: 640px) { .welcome h1 { font-size: 48px; } }
        .welcome p { margin-top: 12px; max-width: 30rem; font-size: 18px; color: var(--muted); }
        .starters { display: grid; gap: 8px; margin-top: 32px; }
        .starters button { display: flex; align-items: center; justify-content: space-between; gap: 16px; width: 100%; padding: 14px 18px; border: 1px solid var(--line); border-radius: 14px; background: var(--card); text-align: left; font-weight: 500; transition: border-color .15s, background .15s; }
        .starters button:hover { border-color: var(--flame); background: var(--tint); }
        .starters svg { flex-shrink: 0; color: var(--muted); }

        .msg { align-self: flex-start; max-width: 85%; padding: 12px 16px; border: 1px solid var(--line); border-radius: 18px 18px 18px 6px; background: var(--card); white-space: pre-wrap; overflow-wrap: anywhere; }
        .msg.mine { align-self: flex-end; border-color: transparent; border-radius: 18px 18px 6px 18px; background: var(--ink); color: var(--on-ink); }
        .msg.failed { border-color: transparent; background: var(--danger-tint); color: var(--danger); }
        .dots { display: inline-flex; gap: 5px; padding: 8px 0; }
        .dots i { width: 6px; height: 6px; border-radius: 50%; background: var(--muted); animation: blink 1.2s infinite both; }
        .dots i:nth-child(2) { animation-delay: .2s; }
        .dots i:nth-child(3) { animation-delay: .4s; }
        @keyframes blink { 0%, 80%, 100% { opacity: .25; } 40% { opacity: 1; } }
        @media (prefers-reduced-motion: reduce) { .dots i { animation: none; opacity: .6; } }

        .composer { padding-bottom: 20px; }
        .field { display: flex; align-items: flex-end; gap: 8px; padding: 8px 8px 8px 18px; border: 1px solid var(--line); border-radius: 18px; background: var(--card); transition: border-color .15s; }
        .field:focus-within { border-color: var(--flame-hover); }
        textarea { flex: 1; min-width: 0; max-height: 200px; padding: 8px 0; border: 0; background: none; color: var(--text); font: inherit; line-height: 1.5; resize: none; outline: none; }
        textarea::placeholder { color: var(--muted); opacity: .7; }
        .send { display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; width: 40px; height: 40px; border: 0; border-radius: 10px; background: var(--flame); color: #120e0b; transition: background .15s, opacity .15s; }
        .send:hover { background: var(--flame-hover); }
        .send:disabled { opacity: .45; cursor: default; }
        .send:focus-visible, .new:focus-visible, .starters button:focus-visible { outline: 2px solid var(--flame-hover); outline-offset: 2px; }
        .hint { margin-top: 10px; text-align: center; font-size: 14px; color: var(--muted); }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
    </style>
</head>

<body>
    <div class="shell">
        <header class="bar">
            <a href="/" class="brand">
                <img src="https://leafphp.dev/logo-circle.png" alt="">
                <span>{{ $appName }}</span>
            </a>

            <button type="button" class="new" id="new" hidden>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                New chat
            </button>
        </header>

        <main class="log" id="log" aria-live="polite">
            <div class="welcome" id="welcome">
                <h1>Ask anything</h1>
                <p>Replies stream in from Claude through the /ai/chat route in your app.</p>

                <div class="starters">
                    @foreach ($starters as $starter)
                        <button type="button" data-starter="{{ $starter }}">
                            {{ $starter }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                        </button>
                    @endforeach
                </div>
            </div>
        </main>

        <form class="composer" id="chat">
            <div class="field">
                <label for="input" class="sr-only">Your message</label>
                <textarea id="input" rows="1" placeholder="Type your message" autocomplete="off" autofocus></textarea>
                <button class="send" id="send" aria-label="Send message">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"></path><path d="m5 12 7-7 7 7"></path></svg>
                </button>
            </div>
            <p class="hint">Enter sends your message. Shift and Enter starts a new line.</p>
        </form>
    </div>

    <script>
        const log = document.getElementById('log');
        const welcome = document.getElementById('welcome');
        const form = document.getElementById('chat');
        const input = document.getElementById('input');
        const send = document.getElementById('send');
        const fresh = document.getElementById('new');
        let history = [];
        let busy = false;

        function bubble(role, text) {
            const el = document.createElement('div');
            el.className = 'msg' + (role === 'user' ? ' mine' : '');
            el.textContent = text;
            log.appendChild(el);
            log.scrollTop = log.scrollHeight;
            return el;
        }

        function fail(el, message) {
            el.classList.add('failed');
            el.textContent = message;
        }

        function resize() {
            input.style.height = 'auto';
            input.style.height = input.scrollHeight + 'px';
        }

        async function ask(text) {
            if (busy || !text) return;

            busy = true;
            send.disabled = true;
            welcome.hidden = true;
            fresh.hidden = false;
            input.value = '';
            resize();

            history.push({ role: 'user', content: text });
            bubble('user', text);

            const reply = bubble('assistant', '');
            reply.innerHTML = '<span class="dots" aria-label="Thinking"><i></i><i></i><i></i></span>';
            let answer = '';

            try {
                const res = await fetch('/ai/chat', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ messages: history }),
                });

                // A failed request answers with JSON instead of a stream
                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    throw new Error(data.error || 'The request failed with status ' + res.status + '.');
                }

                const reader = res.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;
                    buffer += decoder.decode(value, { stream: true });

                    const lines = buffer.split('\n\n');
                    buffer = lines.pop();

                    for (const line of lines) {
                        if (!line.startsWith('data: ')) continue;
                        const payload = line.slice(6);
                        if (payload === '[DONE]') continue;
                        const data = JSON.parse(payload);
                        if (data.error) throw new Error(data.error);
                        if (data.text) {
                            answer += data.text;
                            reply.textContent = answer;
                        }
                        log.scrollTop = log.scrollHeight;
                    }
                }

                if (!answer) throw new Error('No reply came back. Try again.');
                history.push({ role: 'assistant', content: answer });
            } catch (err) {
                fail(reply, err.message);
                history.pop();
            }

            busy = false;
            send.disabled = false;
            input.focus();
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            ask(input.value.trim());
        });

        input.addEventListener('input', resize);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                ask(input.value.trim());
            }
        });

        document.querySelectorAll('[data-starter]').forEach((button) => {
            button.addEventListener('click', () => ask(button.dataset.starter));
        });

        fresh.addEventListener('click', () => {
            if (busy) return;
            history = [];
            log.querySelectorAll('.msg').forEach((el) => el.remove());
            welcome.hidden = false;
            fresh.hidden = true;
            input.focus();
        });
    </script>
</body>

</html>
