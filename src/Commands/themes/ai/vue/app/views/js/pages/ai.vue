<script setup>
import { ref, nextTick } from 'vue';
import { Head } from '@inertiajs/vue3';

const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';

// Starter questions shown before the first message. Change them to fit your product.
const starters = [
    'What can you help me with?',
    'Explain how routing works in Leaf',
    'Write a welcome email for new users',
];

// What is on screen. The history below is what gets sent to /ai/chat.
const messages = ref([]);
const input = ref('');
const busy = ref(false);
const log = ref(null);
const inputEl = ref(null);
let history = [];

const scrollToBottom = async () => {
    await nextTick();

    if (log.value) {
        log.value.scrollTop = log.value.scrollHeight;
    }
};

const resize = () => {
    if (!inputEl.value) {
        return;
    }

    inputEl.value.style.height = 'auto';
    inputEl.value.style.height = inputEl.value.scrollHeight + 'px';
};

const ask = async (text) => {
    if (busy.value || !text) {
        return;
    }

    busy.value = true;
    input.value = '';
    nextTick(resize);

    history.push({ role: 'user', content: text });
    messages.value.push({ role: 'user', content: text });
    messages.value.push({ role: 'assistant', content: '', failed: false });

    const reply = messages.value[messages.value.length - 1];
    let answer = '';
    scrollToBottom();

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
                    reply.content = answer;
                }
                scrollToBottom();
            }
        }

        if (!answer) throw new Error('No reply came back. Try again.');
        history.push({ role: 'assistant', content: answer });
    } catch (err) {
        reply.failed = true;
        reply.content = err.message;
        history.pop();
    }

    busy.value = false;
    await nextTick();
    inputEl.value?.focus();
};

const submit = () => ask(input.value.trim());

const onKeydown = (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        submit();
    }
};

const newChat = () => {
    if (busy.value) {
        return;
    }

    history = [];
    messages.value = [];
    inputEl.value?.focus();
};

const focus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring';
</script>

<template>
    <!-- The colours come from the app theme in app/views/css/app.css -->
    <div class="bg-sidebar text-base leading-[1.6] text-foreground">
        <Head title="Chat" />

        <div class="mx-auto flex h-svh max-w-[760px] flex-col px-6">
            <header class="flex items-center justify-between gap-4 pb-4 pt-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-tight">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                    <span>{{ appName }}</span>
                </a>

                <button v-if="messages.length" type="button" @click="newChat"
                    :class="['inline-flex h-9 cursor-pointer items-center gap-2 rounded-[10px] border border-input bg-card px-3.5 text-sm font-medium transition-colors hover:border-muted-foreground dark:bg-white/[0.04]', focus]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="M12 5v14"></path>
                    </svg>
                    New chat
                </button>
            </header>

            <main ref="log" class="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto pb-6 pt-4" aria-live="polite">
                <div v-if="!messages.length" class="my-auto py-6">
                    <h1 class="text-4xl font-semibold leading-[1.1] text-balance sm:text-5xl">Ask anything</h1>
                    <p class="mt-3 max-w-[30rem] text-lg text-pretty text-muted-foreground">
                        Replies stream in from Claude through the /ai/chat route in your app.
                    </p>

                    <div class="mt-8 grid gap-2">
                        <button v-for="starter in starters" :key="starter" type="button" @click="ask(starter)"
                            :class="['flex w-full cursor-pointer items-center justify-between gap-4 rounded-[14px] border border-input bg-card px-[18px] py-3.5 text-left font-medium transition-colors hover:border-primary hover:bg-primary/10 dark:bg-white/[0.04] dark:hover:bg-primary/[0.14]', focus]">
                            {{ starter }}
                            <svg class="shrink-0 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div v-for="(message, index) in messages" :key="index"
                    class="max-w-[85%] whitespace-pre-wrap rounded-[18px] border px-4 py-3 [overflow-wrap:anywhere]"
                    :class="[
                        message.role === 'user'
                            ? 'self-end rounded-br-[6px] border-transparent bg-foreground text-background'
                            : 'self-start rounded-bl-[6px]',
                        message.role !== 'user' && message.failed ? 'border-transparent bg-destructive/10 text-destructive' : '',
                        message.role !== 'user' && !message.failed ? 'border-input bg-card dark:bg-white/[0.04]' : '',
                    ]"><span v-if="message.role !== 'user' && !message.content" class="dots" aria-label="Thinking"><i></i><i></i><i></i></span><template v-else>{{ message.content }}</template></div>
            </main>

            <form class="pb-5" @submit.prevent="submit">
                <div class="flex items-end gap-2 rounded-[18px] border border-input bg-card py-2 pl-[18px] pr-2 transition-colors focus-within:border-ring dark:bg-white/[0.04]">
                    <label for="input" class="sr-only">Your message</label>
                    <textarea id="input" ref="inputEl" v-model="input" rows="1" placeholder="Type your message" autocomplete="off" autofocus
                        class="max-h-[200px] min-w-0 flex-1 resize-none border-0 bg-transparent py-2 leading-normal text-foreground outline-none placeholder:text-muted-foreground/70"
                        @input="resize" @keydown="onKeydown"></textarea>
                    <button :disabled="busy" aria-label="Send message"
                        :class="['inline-flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-[10px] bg-primary text-primary-foreground transition-[background-color,opacity] hover:bg-[#d4652e] disabled:cursor-default disabled:opacity-45', focus]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 19V5"></path>
                            <path d="m5 12 7-7 7 7"></path>
                        </svg>
                    </button>
                </div>
                <p class="mt-2.5 text-center text-sm text-muted-foreground">Enter sends your message. Shift and Enter starts a new line.</p>
            </form>
        </div>
    </div>
</template>

<style scoped>
.dots {
    display: inline-flex;
    gap: 5px;
    padding: 8px 0;
}

.dots i {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--color-muted-foreground);
    animation: blink 1.2s infinite both;
}

.dots i:nth-child(2) {
    animation-delay: 0.2s;
}

.dots i:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes blink {
    0%, 80%, 100% {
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
