<script>
    import { tick } from "svelte";
    import { Link } from "@inertiajs/svelte";

    // Starter questions shown before the first message. Change them to fit your product.
    const starters = [
        "What can you help me with?",
        "Explain how routing works in Leaf",
        "Write a welcome email for new users",
    ];

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

    // messages is what the page shows, history is what gets sent to /ai/chat
    let messages = $state([]);
    let history = [];
    let input = $state("");
    let busy = $state(false);
    let log;
    let field;

    const started = $derived(messages.length > 0);

    const scrollToBottom = async () => {
        await tick();

        if (log) {
            log.scrollTop = log.scrollHeight;
        }
    };

    const resize = async () => {
        await tick();

        if (field) {
            field.style.height = "auto";
            field.style.height = field.scrollHeight + "px";
        }
    };

    const ask = async (text) => {
        if (busy || !text) return;

        busy = true;
        input = "";
        resize();

        history.push({ role: "user", content: text });
        messages.push({ role: "user", content: text });
        messages.push({ role: "assistant", content: "" });
        // grab the proxied version so edits are reactive
        const reply = messages[messages.length - 1];
        scrollToBottom();

        try {
            const res = await fetch("/ai/chat", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ messages: history }),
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
                    if (data.text) reply.content += data.text;
                    scrollToBottom();
                }
            }

            if (!reply.content) throw new Error("No reply came back. Try again.");
            history.push({ role: "assistant", content: reply.content });
        } catch (err) {
            reply.failed = true;
            reply.content = err.message;
            history.pop();
        }

        busy = false;
        field?.focus();
    };

    const submit = (e) => {
        e.preventDefault();

        ask(input.trim());
    };

    const keydown = (e) => {
        if (e.key === "Enter" && !e.shiftKey) {
            e.preventDefault();

            ask(input.trim());
        }
    };

    const reset = () => {
        if (busy) return;

        history = [];
        messages = [];
        field?.focus();
    };

    // The colours come from the app theme in app/views/css/app.css.
    const bubble =
        "max-w-[85%] whitespace-pre-wrap border px-4 py-3 [overflow-wrap:anywhere]";
    const focus =
        "focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring";
</script>

<svelte:head>
    <title>Chat - {appName}</title>
</svelte:head>

<div class="bg-sidebar text-base leading-[1.6] text-foreground">
    <div class="mx-auto flex h-svh max-w-[760px] flex-col px-6">
        <header class="flex items-center justify-between gap-4 pb-4 pt-6">
            <Link
                href="/"
                class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-tight"
            >
                <img
                    src="https://leafphp.dev/logo-circle.png"
                    alt=""
                    class="size-8"
                />
                <span>{appName}</span>
            </Link>

            {#if started}
                <button
                    type="button"
                    onclick={reset}
                    class="inline-flex h-9 cursor-pointer items-center gap-2 rounded-[10px] border border-input bg-card px-3.5 text-sm font-medium transition-colors hover:border-muted-foreground dark:bg-white/[0.04] {focus}"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                        ><path d="M5 12h14"></path><path d="M12 5v14"
                        ></path></svg
                    >
                    New chat
                </button>
            {/if}
        </header>

        <main
            bind:this={log}
            class="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto pb-6 pt-4"
            aria-live="polite"
        >
            {#if !started}
                <div class="my-auto py-6">
                    <h1
                        class="text-balance font-display text-4xl font-semibold leading-[1.1] tracking-tight sm:text-5xl"
                    >
                        Ask anything
                    </h1>
                    <p
                        class="mt-3 max-w-[30rem] text-pretty text-lg text-muted-foreground"
                    >
                        Replies stream in from Claude through the /ai/chat route
                        in your app.
                    </p>

                    <div class="mt-8 grid gap-2">
                        {#each starters as starter (starter)}
                            <button
                                type="button"
                                onclick={() => ask(starter)}
                                class="group flex w-full cursor-pointer items-center justify-between gap-4 rounded-[14px] border border-input bg-card px-[18px] py-3.5 text-left font-medium transition-colors hover:border-primary hover:bg-primary/10 dark:bg-white/[0.04] dark:hover:bg-primary/[0.14] {focus}"
                            >
                                {starter}
                                <svg
                                    class="shrink-0 text-muted-foreground"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                    ><path d="M5 12h14"></path><path
                                        d="m12 5 7 7-7 7"
                                    ></path></svg
                                >
                            </button>
                        {/each}
                    </div>
                </div>
            {/if}

            {#each messages as message}
                {#if message.role === "user"}
                    <div
                        class="{bubble} self-end rounded-[18px_18px_6px_18px] border-transparent bg-foreground text-background"
                    >{message.content}</div>
                {:else if message.failed}
                    <div
                        class="{bubble} self-start rounded-[18px_18px_18px_6px] border-transparent bg-destructive/10 text-destructive"
                    >{message.content}</div>
                {:else}
                    <div
                        class="{bubble} self-start rounded-[18px_18px_18px_6px] border-input bg-card dark:bg-white/[0.04]"
                    >{#if message.content}{message.content}{:else}<span
                                class="dots"
                                aria-label="Thinking"
                                ><i class="bg-muted-foreground"></i><i
                                    class="bg-muted-foreground"
                                ></i><i class="bg-muted-foreground"></i></span
                            >{/if}</div>
                {/if}
            {/each}
        </main>

        <form onsubmit={submit} class="pb-5">
            <div
                class="flex items-end gap-2 rounded-[18px] border border-input bg-card py-2 pl-[18px] pr-2 transition-colors focus-within:border-ring dark:bg-white/[0.04]"
            >
                <label for="input" class="sr-only">Your message</label>
                <!-- svelte-ignore a11y_autofocus -->
                <textarea
                    id="input"
                    rows="1"
                    placeholder="Type your message"
                    autocomplete="off"
                    autofocus
                    bind:this={field}
                    bind:value={input}
                    oninput={resize}
                    onkeydown={keydown}
                    class="max-h-[200px] min-w-0 flex-1 resize-none border-0 bg-transparent py-2 leading-normal text-foreground outline-none placeholder:text-muted-foreground/70"
                ></textarea>
                <button
                    aria-label="Send message"
                    disabled={busy}
                    class="inline-flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-[10px] bg-primary text-primary-foreground transition-[background-color,opacity] hover:bg-primary/90 disabled:cursor-default disabled:opacity-45 {focus}"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                        ><path d="M12 19V5"></path><path d="m5 12 7-7 7 7"
                        ></path></svg
                    >
                </button>
            </div>
            <p class="mt-2.5 text-center text-sm text-muted-foreground">
                Enter sends your message. Shift and Enter starts a new line.
            </p>
        </form>
    </div>
</div>

<style>
    .dots {
        display: inline-flex;
        gap: 5px;
        padding: 8px 0;
    }
    .dots i {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        animation: blink 1.2s infinite both;
    }
    .dots i:nth-child(2) {
        animation-delay: 0.2s;
    }
    .dots i:nth-child(3) {
        animation-delay: 0.4s;
    }
    @keyframes blink {
        0%,
        80%,
        100% {
            opacity: 0.25;
        }
        40% {
            opacity: 1;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        .dots i {
            animation: none;
            opacity: 0.6;
        }
    }
</style>
