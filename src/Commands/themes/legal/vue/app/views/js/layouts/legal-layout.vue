<script setup>
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({
    title: String,
    lead: String,
    updated: String,
    sections: {
        type: Array,
        default: () => [],
    },
});

const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';
const year = new Date().getFullYear();

const pages = [
    { href: '/privacy', label: 'Privacy' },
    { href: '/terms', label: 'Terms' },
];

const page = usePage();
const currentPath = computed(() => page.url.split(/[?#]/)[0]);

// 1 becomes 01
const number = (index) => String(index + 1).padStart(2, '0');
</script>

<template>
    <!--
        The legal pages are plain on purpose: black, white and grey, set like a document.
        They use their own fixed colours instead of the app theme. Change the values here to restyle them.
    -->
    <div
        class="min-h-svh bg-[var(--page)] leading-[1.75] text-[var(--text)] [--box:#fafafa] [--line:#e7e7e7] [--muted:#6b6b6b] [--page:#ffffff] [--text:#111111] dark:[--box:#161616] dark:[--line:#272727] dark:[--muted:#9b9b9b] dark:[--page:#0f0f0f] dark:[--text:#ededed]">
        <Head :title="title" />

        <div class="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
            <header class="flex items-center justify-between gap-4 border-b border-[var(--line)] py-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-lg font-semibold tracking-[-0.02em]">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-7" />
                    <span>{{ appName }}</span>
                </a>

                <nav class="flex gap-5 text-sm" aria-label="Legal pages">
                    <Link v-for="item in pages" :key="item.href" :href="item.href"
                        :aria-current="currentPath === item.href ? 'page' : undefined"
                        class="border-b border-transparent py-1 text-[var(--muted)] transition-colors hover:text-[var(--text)] aria-[current=page]:border-[var(--text)] aria-[current=page]:text-[var(--text)]">
                        {{ item.label }}
                    </Link>
                </nav>
            </header>

            <main class="flex-1 pb-24 pt-16">
                <p class="text-sm text-[var(--muted)]">Last updated {{ updated }}</p>
                <h1 class="mt-2.5 text-[44px] font-semibold leading-[1.15] tracking-[-0.02em] sm:text-[56px]">{{ title }}</h1>
                <p class="mt-5 text-[19px] leading-[1.6] text-[var(--muted)]">{{ lead }}</p>

                <nav class="mt-12 border-y border-[var(--line)] py-6" aria-label="On this page">
                    <ol class="grid gap-x-8 gap-y-1.5 text-[15px] sm:grid-cols-2">
                        <li v-for="(section, index) in sections" :key="section.id">
                            <a :href="`#${section.id}`" class="flex gap-3 text-[var(--muted)] transition-colors hover:text-[var(--text)]">
                                <span class="tabular-nums" aria-hidden="true">{{ number(index) }}</span>
                                {{ section.title }}
                            </a>
                        </li>
                    </ol>
                </nav>

                <div class="mt-14 grid gap-12">
                    <section v-for="(section, index) in sections" :id="section.id" :key="section.id" class="scroll-mt-6">
                        <h2 class="flex gap-3.5 text-2xl font-semibold leading-[1.15] tracking-[-0.02em]">
                            <span class="font-normal tabular-nums text-[var(--muted)]" aria-hidden="true">{{ number(index) }}</span>
                            {{ section.title }}
                        </h2>

                        <!-- A section you still need to write. Remove todo: true from the section once you have. -->
                        <div v-if="section.todo" class="mt-3.5 rounded-lg border border-dashed border-[var(--muted)] bg-[var(--box)] px-[18px] py-4">
                            <strong class="block text-xs font-semibold uppercase tracking-[0.06em] text-[var(--muted)]">To write</strong>
                            <p class="mt-1.5">{{ section.text }}</p>
                        </div>

                        <!-- A written section can hold HTML, such as a link -->
                        <p v-else class="mt-3 text-[17px] [&_a]:underline [&_a]:underline-offset-[3px]" v-html="section.text"></p>
                    </section>
                </div>
            </main>

            <footer class="flex flex-wrap justify-between gap-x-6 gap-y-2 border-t border-[var(--line)] py-6 text-sm text-[var(--muted)]">
                <span>&copy; {{ year }} {{ appName }}</span>
                <nav class="flex gap-5" aria-label="Legal">
                    <Link href="/privacy" class="transition-colors hover:text-[var(--text)]">Privacy</Link>
                    <Link href="/terms" class="transition-colors hover:text-[var(--text)]">Terms</Link>
                </nav>
            </footer>
        </div>
    </div>
</template>
