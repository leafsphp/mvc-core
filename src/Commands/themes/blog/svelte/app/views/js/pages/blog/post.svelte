<script>
    import { Link } from "@inertiajs/svelte";

    import BlogLayout from "@/layouts/blog-layout.svelte";
    import { formatDate } from "@/utils/format-date";

    const { post, newer = null, older = null } = $props();

    const neighbour =
        "grid gap-1 rounded-lg border border-input bg-card px-[22px] py-5 transition-colors hover:border-primary dark:border-border dark:bg-white/[0.04] dark:hover:border-primary";
</script>

<BlogLayout title={post.title} description={post.description}>
    <Link
        href="/blog"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
    >
        <svg
            width="16"
            height="16"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M19 12H5"></path>
            <path d="m11 18-6-6 6-6"></path>
        </svg>
        All posts
    </Link>

    <article>
        <header
            class="mt-6 rounded-xl bg-primary/10 px-7 py-8 dark:bg-primary/[0.14] sm:px-10 sm:py-11"
        >
            <p class="flex flex-wrap gap-2 text-sm font-medium text-link">
                <time datetime={post.date}>{formatDate(post.date)}</time>
                <span aria-hidden="true">&middot;</span>
                {post.minutes} min read
            </p>
            <h1
                class="mt-3.5 text-4xl font-semibold leading-[1.1] sm:text-5xl sm:leading-[1.1]"
            >
                {post.title}
            </h1>
            {#if post.description}
                <p class="mt-3 text-lg text-muted-foreground">
                    {post.description}
                </p>
            {/if}
        </header>

        <div class="content mt-10 px-1 text-lg leading-[1.75] sm:px-10">
            {@html post.html}
        </div>
    </article>

    {#if newer || older}
        <nav
            class="mt-16 grid gap-4 border-t border-input pt-8 dark:border-border sm:grid-cols-2"
            aria-label="More posts"
        >
            {#if older}
                <Link class={neighbour} href={`/blog/${older.slug}`}>
                    <span class="text-sm text-muted-foreground"
                        >Previous post</span
                    >
                    <strong
                        class="font-display text-xl font-semibold leading-[1.3] tracking-tight"
                        >{older.title}</strong
                    >
                </Link>
            {/if}
            {#if newer}
                <Link
                    class="{neighbour} sm:col-start-2 sm:text-right"
                    href={`/blog/${newer.slug}`}
                >
                    <span class="text-sm text-muted-foreground">Next post</span>
                    <strong
                        class="font-display text-xl font-semibold leading-[1.3] tracking-tight"
                        >{newer.title}</strong
                    >
                </Link>
            {/if}
        </nav>
    {/if}
</BlogLayout>

<!--
    The post body is HTML made from your markdown, so it is styled here by tag.
    The colours are the theme variables from app/views/css/app.css.
-->
<style>
    .content {
        --tint: color-mix(in srgb, var(--primary) 10%, transparent);
        --line: var(--input);
    }

    :global(.dark) .content {
        --tint: color-mix(in srgb, var(--primary) 14%, transparent);
        --line: var(--border);
    }

    .content > :global(* + *) {
        margin-top: 20px;
    }

    .content :global(h2) {
        margin-top: 44px;
        font-size: 30px;
        font-weight: 600;
        line-height: 1.15;
    }

    .content :global(h3) {
        margin-top: 36px;
        font-size: 20px;
        font-weight: 600;
        line-height: 1.15;
    }

    .content :global(a) {
        color: var(--link);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .content :global(ul),
    .content :global(ol) {
        padding-left: 24px;
    }

    .content :global(ul) {
        list-style: disc;
    }

    .content :global(ol) {
        list-style: decimal;
    }

    .content :global(li + li) {
        margin-top: 6px;
    }

    .content :global(img) {
        max-width: 100%;
        height: auto;
        border-radius: 14px;
    }

    .content :global(blockquote) {
        padding-left: 20px;
        border-left: 3px solid var(--primary);
        color: var(--muted-foreground);
    }

    .content :global(hr) {
        border: 0;
        border-top: 1px solid var(--line);
        margin: 40px 0;
    }

    .content :global(code) {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas,
            monospace;
        font-size: 0.86em;
        background: var(--tint);
        color: var(--link);
        padding: 2px 6px;
        border-radius: 6px;
    }

    .content :global(pre) {
        background: #120e0b;
        color: #f7f4ef;
        padding: 20px 22px;
        border-radius: 14px;
        border: 1px solid var(--line);
        overflow-x: auto;
        font-size: 14px;
        line-height: 1.7;
    }

    .content :global(pre code) {
        background: none;
        color: inherit;
        padding: 0;
        font-size: inherit;
    }
</style>
