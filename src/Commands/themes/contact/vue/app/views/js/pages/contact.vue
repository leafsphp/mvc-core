<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    sent: {
        type: Boolean,
        default: false,
    },
    contactEmail: {
        type: String,
        default: '',
    },
});

const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';
const year = new Date().getFullYear();

const form = useForm({
    name: '',
    email: '',
    message: '',
});

const submit = () => {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};

const label = 'text-sm font-medium';
const control =
    'w-full rounded-md border border-[var(--line)] bg-card text-[15px] transition-colors placeholder:text-muted-foreground/70 hover:border-muted-foreground focus-visible:border-primary focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-primary/10 aria-invalid:border-destructive dark:bg-white/[0.04] dark:focus-visible:outline-primary/[0.14]';
const input = `${control} h-[46px] px-3`;
const textarea = `${control} min-h-[180px] resize-y p-3`;
const button =
    'inline-flex h-[46px] cursor-pointer items-center justify-center rounded-md px-[22px] text-[15px] font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link';
</script>

<template>
    <!-- The colours come from the app theme in app/views/css/app.css -->
    <div class="min-h-svh bg-sidebar leading-[1.6] [--line:#e4ddd3] dark:[--line:rgb(255_255_255/0.12)]">
        <Head title="Contact" />

        <div class="mx-auto flex min-h-svh max-w-[1040px] flex-col px-6">
            <header class="flex items-center justify-between gap-4 py-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                    <span>{{ appName }}</span>
                </a>
            </header>

            <main class="grid flex-1 content-center gap-4 pb-16 pt-6 min-[900px]:grid-cols-[5fr_6fr]">
                <section class="flex flex-col justify-between gap-12 rounded-[18px] bg-primary/10 p-7 dark:bg-primary/[0.14] sm:p-10">
                    <div>
                        <h1 class="text-5xl font-semibold leading-[1.1] sm:text-[64px]">Talk to us</h1>
                        <p class="mt-4 max-w-sm text-lg text-muted-foreground">Send a question, some feedback or an idea, and we will write back.</p>
                    </div>

                    <p v-if="contactEmail">
                        <span class="block text-sm font-medium text-link">Or write to us directly</span>
                        <a :href="`mailto:${contactEmail}`"
                            class="group mt-1.5 inline-flex items-center gap-2 font-display text-[22px] font-semibold tracking-[-0.01em] [overflow-wrap:anywhere]">
                            {{ contactEmail }}
                            <svg class="shrink-0 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" width="20"
                                height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7"></path>
                                <path d="M8 7h9v9"></path>
                            </svg>
                        </a>
                    </p>
                </section>

                <section class="rounded-[18px] border border-[var(--line)] bg-card p-7 dark:bg-white/[0.04] sm:p-9"
                    :class="{ 'grid content-center': sent }">
                    <div v-if="sent" class="py-5 text-center" role="status">
                        <span class="inline-flex size-14 items-center justify-center rounded-full bg-success/10 text-success dark:bg-success/[0.12]">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                        </span>
                        <h2 class="mt-5 text-[28px] font-semibold leading-[1.1]">Message sent</h2>
                        <p class="mx-auto mb-6 mt-2 max-w-[22rem] text-muted-foreground">
                            Thanks for writing. We will reply to the email address you gave us.
                        </p>
                        <Link href="/contact" :class="[button, 'border border-[var(--line)] hover:bg-primary/10 dark:hover:bg-primary/[0.14]']">
                            Send another message
                        </Link>
                    </div>

                    <form v-else class="grid gap-5" @submit.prevent="submit">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="grid content-start gap-2">
                                <label for="name" :class="label">Name</label>
                                <input id="name" name="name" autocomplete="name" placeholder="Ada Mensah" required
                                    v-model="form.name" :class="input"
                                    :aria-invalid="form.errors.name ? 'true' : undefined"
                                    :aria-describedby="form.errors.name ? 'name-error' : undefined" />
                                <p v-if="form.errors.name" id="name-error" class="text-[13px] text-destructive">{{ form.errors.name }}</p>
                            </div>

                            <div class="grid content-start gap-2">
                                <label for="email" :class="label">Email</label>
                                <input id="email" name="email" type="email" autocomplete="email" placeholder="you@example.com" required
                                    v-model="form.email" :class="input"
                                    :aria-invalid="form.errors.email ? 'true' : undefined"
                                    :aria-describedby="form.errors.email ? 'email-error' : undefined" />
                                <p v-if="form.errors.email" id="email-error" class="text-[13px] text-destructive">{{ form.errors.email }}</p>
                            </div>
                        </div>

                        <div class="grid content-start gap-2">
                            <label for="message" :class="label">Message</label>
                            <textarea id="message" name="message" placeholder="How can we help?" required
                                v-model="form.message" :class="textarea"
                                :aria-invalid="form.errors.message ? 'true' : undefined"
                                :aria-describedby="form.errors.message ? 'message-error' : undefined"></textarea>
                            <p v-if="form.errors.message" id="message-error" class="text-[13px] text-destructive">{{ form.errors.message }}</p>
                            <p v-else class="text-[13px] text-muted-foreground">At least 10 characters.</p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                            <p class="text-[13px] text-muted-foreground">We reply to the email you give us.</p>
                            <button type="submit" :disabled="form.processing"
                                :class="[button, 'bg-primary text-primary-foreground hover:bg-[#d4652e] disabled:opacity-60']">
                                Send message
                            </button>
                        </div>
                    </form>
                </section>
            </main>

            <footer class="border-t border-[var(--line)] py-6 text-sm text-muted-foreground">
                &copy; {{ year }} {{ appName }}
            </footer>
        </div>
    </div>
</template>
