<script setup>
import { Link } from '@inertiajs/vue3';
import Layout from '@/layouts/blog-layout.vue';
import { formatPostDate } from '@/utils/blog-date';

defineProps({
    post: {
        type: Object,
        required: true,
    },
    newer: {
        type: Object,
        default: null,
    },
    older: {
        type: Object,
        default: null,
    },
});

const neighbour =
    'grid gap-1 rounded-lg border border-input bg-card px-[22px] py-5 transition-colors hover:border-primary dark:border-border dark:bg-white/[0.04] dark:hover:border-primary';
</script>

<template>
    <Layout :title="post.title" :description="post.description">
        <Link href="/blog"
            class="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m11 18-6-6 6-6"></path>
            </svg>
            All posts
        </Link>

        <article>
            <header class="mt-6 rounded-[18px] bg-primary/10 px-7 py-8 dark:bg-primary/[0.14] sm:px-10 sm:py-11">
                <p class="flex flex-wrap gap-2 text-sm font-medium text-link">
                    <time :datetime="post.date">{{ formatPostDate(post.date) }}</time>
                    <span aria-hidden="true">&middot;</span>
                    {{ post.minutes }} min read
                </p>
                <h1 class="mt-3.5 text-4xl font-semibold leading-[1.1] sm:text-5xl">{{ post.title }}</h1>
                <p v-if="post.description" class="mt-3 text-lg text-muted-foreground">{{ post.description }}</p>
            </header>

            <!-- post.html is made on the server from the markdown file (Parsedown, safe mode) -->
            <div class="content mt-10 px-1 text-lg leading-[1.75] sm:px-10" v-html="post.html"></div>
        </article>

        <nav v-if="newer || older" class="mt-16 grid gap-4 border-t border-input pt-8 dark:border-border sm:grid-cols-2"
            aria-label="More posts">
            <Link v-if="older" :href="`/blog/${older.slug}`" :class="neighbour">
                <span class="text-sm text-muted-foreground">Previous post</span>
                <strong class="font-display text-xl font-semibold leading-[1.3] tracking-tight">{{ older.title }}</strong>
            </Link>
            <Link v-if="newer" :href="`/blog/${newer.slug}`" :class="[neighbour, 'sm:col-start-2 sm:text-right']">
                <span class="text-sm text-muted-foreground">Next post</span>
                <strong class="font-display text-xl font-semibold leading-[1.3] tracking-tight">{{ newer.title }}</strong>
            </Link>
        </nav>
    </Layout>
</template>

<!--
    The post body arrives as HTML, so it is styled from here instead of with classes.
    The colours are the theme variables from app/views/css/app.css.
-->
<style scoped>
.content > :deep(* + *) {
    margin-top: 20px;
}

.content :deep(h2),
.content :deep(h3) {
    font-weight: 600;
    letter-spacing: -0.025em;
    line-height: 1.15;
}

.content :deep(h2) {
    margin-top: 44px;
    font-size: 30px;
}

.content :deep(h3) {
    margin-top: 36px;
    font-size: 20px;
}

.content :deep(a) {
    color: var(--link);
    text-decoration: underline;
    text-underline-offset: 3px;
}

.content :deep(ul),
.content :deep(ol) {
    padding-left: 24px;
}

.content :deep(ul) {
    list-style: disc;
}

.content :deep(ol) {
    list-style: decimal;
}

.content :deep(li + li) {
    margin-top: 6px;
}

.content :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 14px;
}

.content :deep(blockquote) {
    padding-left: 20px;
    border-left: 3px solid var(--primary);
    color: var(--muted-foreground);
}

.content :deep(hr) {
    margin: 40px 0;
    border: 0;
    border-top: 1px solid var(--input);
}

.content :deep(code) {
    padding: 2px 6px;
    border-radius: 6px;
    background: color-mix(in srgb, var(--primary) 10%, transparent);
    color: var(--link);
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.86em;
}

.content :deep(pre) {
    padding: 20px 22px;
    overflow-x: auto;
    border: 1px solid var(--input);
    border-radius: 14px;
    background: #120e0b;
    color: #f7f4ef;
    font-size: 14px;
    line-height: 1.7;
}

.content :deep(pre code) {
    padding: 0;
    background: none;
    color: inherit;
    font-size: inherit;
}

.dark .content :deep(code) {
    background: color-mix(in srgb, var(--primary) 14%, transparent);
}

.dark .content :deep(pre),
.dark .content :deep(hr) {
    border-color: var(--border);
}
</style>
