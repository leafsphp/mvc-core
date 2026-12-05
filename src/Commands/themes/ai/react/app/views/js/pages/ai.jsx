import { Head, Link } from "@inertiajs/react";
import { useEffect, useRef, useState } from "react";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

// Starter questions shown before the first message. Change them to fit your product.
const starters = [
    "What can you help me with?",
    "Explain how routing works in Leaf",
    "Write a welcome email for new users",
];

// The colours come from the app theme in app/views/css/app.css.
// Change them there to restyle the chat along with the rest of the app.
const focus =
    "focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring";

const bubble =
    "max-w-[85%] whitespace-pre-wrap border px-4 py-3 [overflow-wrap:anywhere]";

function bubbleClass(message) {
    if (message.role === "user") {
        return `${bubble} self-end rounded-[18px_18px_6px_18px] border-transparent bg-foreground text-background`;
    }

    if (message.failed) {
        return `${bubble} self-start rounded-[18px_18px_18px_6px] border-transparent bg-destructive/10 text-destructive`;
    }

    return `${bubble} self-start rounded-[18px_18px_18px_6px] border-input bg-card dark:border-white/10 dark:bg-white/[0.04]`;
}

export default function Chat() {
    const [messages, setMessages] = useState([]);
    const [input, setInput] = useState("");
    const [busy, setBusy] = useState(false);
    const history = useRef([]);
    const working = useRef(false);
    const logRef = useRef(null);
    const inputRef = useRef(null);

    useEffect(() => {
        if (logRef.current) {
            logRef.current.scrollTop = logRef.current.scrollHeight;
        }
    }, [messages]);

    // Grows the textarea with its content
    useEffect(() => {
        const el = inputRef.current;

        if (!el) return;

        el.style.height = "auto";
        el.style.height = el.scrollHeight + "px";
    }, [input]);

    const setReply = (reply) => {
        setMessages((current) => {
            const next = [...current];

            next[next.length - 1] = { ...next[next.length - 1], ...reply };

            return next;
        });
    };

    const ask = async (text) => {
        if (working.current || !text) return;

        working.current = true;
        setBusy(true);
        setInput("");

        history.current.push({ role: "user", content: text });

        setMessages((current) => [
            ...current,
            { role: "user", content: text },
            { role: "assistant", content: "" },
        ]);

        let answer = "";

        try {
            const res = await fetch("/ai/chat", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ messages: history.current }),
            });

            // A failed request answers with JSON instead of a stream
            if (!res.ok) {
                const data = await res.json().catch(() => ({}));

                throw new Error(
                    data.error ||
                        "The request failed with status " + res.status + ".",
                );
            }

            const reader = res.body.getReader();
            const decoder = new TextDecoder();
            let buffer = "";

            while (true) {
                const { done, value } = await reader.read();
                if (done) break;
                buffer += decoder.decode(value, { stream: true });

                const lines = buffer.split("\n\n");
                buffer = lines.pop();

                for (const line of lines) {
                    if (!line.startsWith("data: ")) continue;
                    const payload = line.slice(6);
                    if (payload === "[DONE]") continue;
                    const data = JSON.parse(payload);
                    if (data.error) throw new Error(data.error);
                    if (data.text) {
                        answer += data.text;
                        setReply({ content: answer });
                    }
                }
            }

            if (!answer) throw new Error("No reply came back. Try again.");

            history.current.push({ role: "assistant", content: answer });
        } catch (err) {
            setReply({ content: err.message, failed: true });
            history.current.pop();
        }

        working.current = false;
        setBusy(false);
        inputRef.current?.focus();
    };

    const submit = (e) => {
        e.preventDefault();
        ask(input.trim());
    };

    const onKeyDown = (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();
            ask(input.trim());
        }
    };

    const newChat = () => {
        if (working.current) return;

        history.current = [];
        setMessages([]);
        inputRef.current?.focus();
    };

    const started = messages.length > 0;

    return (
        <div className="bg-sidebar text-base leading-[1.6] text-foreground">
            <Head title="Chat" />

            <div className="mx-auto flex h-svh max-w-[760px] flex-col px-6">
                <header className="flex items-center justify-between gap-4 pb-4 pt-6">
                    <Link
                        href="/"
                        className="flex items-center gap-2.5 font-display text-xl font-semibold tracking-tight"
                    >
                        <img
                            src="https://leafphp.dev/logo-circle.png"
                            alt=""
                            className="size-8"
                        />
                        <span>{appName}</span>
                    </Link>

                    {started && (
                        <button
                            type="button"
                            onClick={newChat}
                            className={`inline-flex h-9 cursor-pointer items-center gap-2 rounded-[10px] border border-input bg-card px-3.5 text-sm font-medium transition-colors hover:border-muted-foreground dark:border-white/10 dark:bg-white/[0.04] dark:hover:border-muted-foreground ${focus}`}
                        >
                            <svg
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M5 12h14"></path>
                                <path d="M12 5v14"></path>
                            </svg>
                            New chat
                        </button>
                    )}
                </header>

                <main
                    ref={logRef}
                    className="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto pb-6 pt-4"
                    aria-live="polite"
                >
                    {!started && (
                        <div className="my-auto py-6">
                            <h1 className="text-balance font-display text-4xl font-semibold leading-[1.1] tracking-tight sm:text-5xl">
                                Ask anything
                            </h1>
                            <p className="mt-3 max-w-[30rem] text-pretty text-lg text-muted-foreground">
                                Replies stream in from Claude through the
                                /ai/chat route in your app.
                            </p>

                            <div className="mt-8 grid gap-2">
                                {starters.map((starter) => (
                                    <button
                                        key={starter}
                                        type="button"
                                        onClick={() => ask(starter)}
                                        className={`group flex w-full cursor-pointer items-center justify-between gap-4 rounded-[14px] border border-input bg-card px-[18px] py-3.5 text-left font-medium transition-colors hover:border-primary hover:bg-primary/10 dark:border-white/10 dark:bg-white/[0.04] dark:hover:border-primary dark:hover:bg-primary/[0.14] ${focus}`}
                                    >
                                        {starter}
                                        <svg
                                            className="shrink-0 text-muted-foreground"
                                            width="16"
                                            height="16"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            strokeWidth="2"
                                            strokeLinecap="round"
                                            strokeLinejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M5 12h14"></path>
                                            <path d="m12 5 7 7-7 7"></path>
                                        </svg>
                                    </button>
                                ))}
                            </div>
                        </div>
                    )}

                    {messages.map((message, index) => (
                        <div key={index} className={bubbleClass(message)}>
                            {message.content ||
                                (message.role === "assistant" && (
                                    <span
                                        className="inline-flex gap-[5px] py-2"
                                        aria-label="Thinking"
                                    >
                                        <i className="size-1.5 animate-pulse rounded-full bg-muted-foreground motion-reduce:animate-none motion-reduce:opacity-60"></i>
                                        <i className="size-1.5 animate-pulse rounded-full bg-muted-foreground [animation-delay:.2s] motion-reduce:animate-none motion-reduce:opacity-60"></i>
                                        <i className="size-1.5 animate-pulse rounded-full bg-muted-foreground [animation-delay:.4s] motion-reduce:animate-none motion-reduce:opacity-60"></i>
                                    </span>
                                ))}
                        </div>
                    ))}
                </main>

                <form onSubmit={submit} className="pb-5">
                    <div className="flex items-end gap-2 rounded-[18px] border border-input bg-card py-2 pl-[18px] pr-2 transition-colors focus-within:border-ring dark:border-white/10 dark:bg-white/[0.04] dark:focus-within:border-ring">
                        <label htmlFor="input" className="sr-only">
                            Your message
                        </label>
                        <textarea
                            ref={inputRef}
                            id="input"
                            rows={1}
                            placeholder="Type your message"
                            autoComplete="off"
                            autoFocus
                            value={input}
                            onChange={(e) => setInput(e.target.value)}
                            onKeyDown={onKeyDown}
                            className="max-h-[200px] min-w-0 flex-1 resize-none border-0 bg-transparent py-2 leading-normal text-foreground outline-none placeholder:text-muted-foreground/70"
                        ></textarea>
                        <button
                            disabled={busy}
                            aria-label="Send message"
                            className={`inline-flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-[10px] bg-primary text-primary-foreground transition-[background-color,opacity] hover:bg-ring disabled:cursor-default disabled:opacity-45 ${focus}`}
                        >
                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                strokeWidth="2.5"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M12 19V5"></path>
                                <path d="m5 12 7-7 7 7"></path>
                            </svg>
                        </button>
                    </div>
                    <p className="mt-2.5 text-center text-sm text-muted-foreground">
                        Enter sends your message. Shift and Enter starts a new
                        line.
                    </p>
                </form>
            </div>
        </div>
    );
}
