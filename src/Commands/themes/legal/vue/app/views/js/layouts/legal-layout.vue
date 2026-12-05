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
</script>

<template>
    <!--
        The legal pages are set to look like the landing page: the same bar, colours and footer.
        The colours come from the app theme in app/views/css/app.css.
    -->
    <div class="min-h-svh bg-background leading-[1.75] text-foreground">
        <Head :title="title" />

        <header class="sticky top-0 z-10 border-b bg-background/85 backdrop-blur-md">
            <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-3 px-4 sm:gap-8 sm:px-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                    <span>{{ appName }}</span>
                </a>

                <nav class="flex gap-1" aria-label="Legal pages">
                    <Link v-for="item in pages" :key="item.href" :href="item.href"
                        :aria-current="currentPath === item.href ? 'page' : undefined"
                        class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground aria-[current=page]:text-foreground">
                        {{ item.label }}
                    </Link>
                </nav>

                <a href="/"
                    class="ml-auto hidden h-9 items-center whitespace-nowrap rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-opacity hover:opacity-85 sm:inline-flex">
                    Back to home
                </a>
            </div>
        </header>

        <div class="border-b pb-16 pt-10">
            <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
                <p class="flex gap-2.5 text-[15px] text-muted-foreground">
                    <span>Legal</span>
                    <span class="opacity-50" aria-hidden="true">/</span>
                    <span>{{ title }}</span>
                </p>
                <h1 class="mt-6 text-[40px] font-medium leading-[1.15] tracking-[-0.02em] sm:text-[56px]">{{ title }}</h1>
            </div>
        </div>

        <main class="pb-28 pt-16">
            <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
                <p class="inline-flex h-10 items-center rounded-md border px-4 text-[15px]">Last updated {{ updated }}</p>

                <div class="max-w-4xl">
                    <p class="mt-8 text-lg leading-[1.75]">{{ lead }}</p>

                    <section v-for="section in sections" :id="section.id" :key="section.id" class="mt-12 scroll-mt-[88px]">
                        <h2 class="text-[26px] font-medium leading-[1.15] tracking-[-0.02em]">{{ section.title }}</h2>

                        <!-- A section you still need to write. Remove todo: true from the section once you have. -->
                        <div v-if="section.todo" class="mt-3.5 rounded-md border border-dashed border-muted-foreground px-[18px] py-4">
                            <strong class="block text-xs font-semibold uppercase leading-[1.75] tracking-[0.06em] text-muted-foreground">
                                To write
                            </strong>
                            <p class="mt-1.5">{{ section.text }}</p>
                        </div>

                        <!-- A written section can hold HTML, such as a link -->
                        <p v-else
                            class="mt-3 text-[17px] text-muted-foreground [&_a]:text-link [&_a]:underline [&_a]:underline-offset-[3px]"
                            v-html="section.text"></p>
                    </section>
                </div>
            </div>
        </main>

        <footer class="border-t">
            <div
                class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-4 px-4 py-8 text-sm leading-[1.75] text-muted-foreground sm:px-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-base font-semibold tracking-[-0.02em] text-foreground">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-6" />
                    <span>{{ appName }}</span>
                </a>
                <nav class="flex gap-6" aria-label="Legal">
                    <Link href="/privacy" class="transition-colors hover:text-foreground">Privacy</Link>
                    <Link href="/terms" class="transition-colors hover:text-foreground">Terms</Link>
                </nav>
                <span>&copy; {{ year }} {{ appName }}</span>
            </div>
        </footer>
    </div>
</template>
