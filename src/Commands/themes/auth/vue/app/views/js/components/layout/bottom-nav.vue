<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { currentPath, links } from './links';

defineProps({
    variant: {
        type: String,
        default: 'sidebar',
    },
});

const page = usePage();
const path = computed(() => currentPath(page.url));
</script>

<template>
    <nav aria-label="Main"
        class="fixed inset-x-0 bottom-0 z-30 border-t bg-background/90 backdrop-blur-md"
        :class="variant === 'header' ? 'md:hidden' : 'lg:hidden'">
        <div class="mx-auto flex h-16 max-w-xs items-center justify-around">
            <Link v-for="link in links" :key="link.href" :href="link.href"
                :aria-current="path === link.href ? 'page' : undefined"
                class="flex flex-col items-center gap-1 px-4 text-xs font-medium text-muted-foreground transition-colors hover:text-foreground aria-[current=page]:text-link">
                <component :is="link.icon" class="size-5" />
                {{ link.label }}
            </Link>
        </div>
    </nav>
</template>
