<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { appName, currentPath, links } from './links';

const page = usePage();
const path = computed(() => currentPath(page.url));
</script>

<template>
    <!-- The 'sidebar' variant: a full-height menu down the left side on large screens -->
    <aside class="fixed inset-y-0 left-0 z-30 hidden w-60 flex-col border-r bg-background lg:flex">
        <Link href="/dashboard" class="flex items-center gap-2.5 px-6 pb-4 pt-8">
            <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
            <span class="truncate font-display text-xl font-semibold tracking-tight">{{ appName }}</span>
        </Link>

        <nav aria-label="Main" class="mt-8 grid gap-1">
            <Link v-for="link in links" :key="link.href" :href="link.href"
                :aria-current="path === link.href ? 'page' : undefined"
                class="relative flex h-12 items-center gap-4 px-6 text-sm font-medium text-muted-foreground transition-colors before:absolute before:inset-y-2.5 before:left-0 before:w-0.5 before:rounded-full before:bg-transparent hover:text-foreground aria-[current=page]:text-link aria-[current=page]:before:bg-primary">
                <component :is="link.icon" class="size-5 shrink-0" />
                {{ link.label }}
            </Link>
        </nav>

        <!-- A spot for something you want every signed-in visitor to see -->
        <div class="mx-3 mb-3 mt-auto rounded-3xl bg-accent p-5 text-center">
            <p class="text-sm">Roles, tokens and social sign-in are a few lines away.</p>
            <a href="https://leafphp.dev/docs/auth/" target="_blank" rel="noreferrer"
                class="mt-4 inline-flex h-10 w-full items-center justify-center rounded-full bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                Read the auth docs
            </a>
        </div>
    </aside>
</template>
