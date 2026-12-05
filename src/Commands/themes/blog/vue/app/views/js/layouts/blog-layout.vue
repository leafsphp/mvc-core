<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Blog',
    },
    description: {
        type: String,
        default: '',
    },
});

const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';
const year = new Date().getFullYear();
</script>

<template>
    <!-- The colours come from the app theme in app/views/css/app.css -->
    <div class="min-h-svh bg-sidebar leading-[1.7]">
        <Head :title="title">
            <meta v-if="description" head-key="description" name="description" :content="description" />
        </Head>

        <div class="mx-auto flex min-h-svh max-w-[760px] flex-col px-6">
            <header class="flex items-center justify-between gap-4 py-6">
                <a href="/" class="flex items-center gap-2.5 font-display text-xl font-semibold tracking-[-0.02em]">
                    <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                    <span>{{ appName }}</span>
                </a>

                <nav aria-label="Main">
                    <Link href="/blog"
                        class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-primary/10 hover:text-foreground dark:hover:bg-primary/[0.14]">
                        Blog
                    </Link>
                </nav>
            </header>

            <main class="flex-1 pb-[72px] pt-10">
                <slot />
            </main>

            <footer class="border-t border-input py-6 text-sm text-muted-foreground dark:border-border">
                &copy; {{ year }} {{ appName }}
            </footer>
        </div>
    </div>
</template>
