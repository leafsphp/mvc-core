<script>
    import { Link } from "@inertiajs/svelte";

    import BlogLayout from "@/layouts/blog-layout.svelte";
    import { formatDate } from "@/utils/format-date";

    const { posts = [] } = $props();

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
</script>

<BlogLayout title="Blog">
    <h1 class="text-[44px] font-semibold leading-[1.15] sm:text-[56px]">Blog</h1>
    <p class="mt-3 text-lg text-muted-foreground">
        News and notes from the {appName} team.
    </p>

    {#if posts.length === 0}
        <p
            class="mt-12 rounded-xl border border-dashed border-input px-7 py-10 text-center text-muted-foreground dark:border-border"
        >
            No posts yet. Add a markdown file to app/blog to publish one.
        </p>
    {:else}
        <ul class="mt-12 grid gap-4">
            {#each posts as post (post.slug)}
                <li>
                    <Link
                        href={`/blog/${post.slug}`}
                        class="group block rounded-xl border border-input bg-card p-7 transition-colors hover:border-primary dark:border-border dark:bg-white/[0.04] dark:hover:border-primary"
                    >
                        <time
                            class="text-sm text-muted-foreground"
                            datetime={post.date}>{formatDate(post.date)}</time
                        >
                        <h2 class="mt-2 text-[26px] font-semibold leading-[1.15]">
                            {post.title}
                        </h2>
                        {#if post.description}
                            <p class="mt-2 text-muted-foreground">
                                {post.description}
                            </p>
                        {/if}
                        <span
                            class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-link"
                        >
                            Read post
                            <svg
                                class="transition-transform group-hover:translate-x-[3px]"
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
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </span>
                    </Link>
                </li>
            {/each}
        </ul>
    {/if}
</BlogLayout>
