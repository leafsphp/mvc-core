import { Link } from "@inertiajs/react";

import BlogLayout, { formatDate } from "@/layouts/blog-layout";

const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";

export default function BlogIndex({ posts = [] }) {
    return (
        <BlogLayout title="Blog">
            <h1 className="text-[44px] font-semibold leading-[1.15] tracking-[-0.02em] sm:text-[56px]">
                Blog
            </h1>
            <p className="mt-3 text-lg text-muted-foreground">
                News and notes from the {appName} team.
            </p>

            {posts.length === 0 ? (
                <p className="mt-12 rounded-[18px] border border-dashed border-input px-7 py-10 text-center text-muted-foreground dark:border-border">
                    No posts yet. Add a markdown file to app/blog to publish
                    one.
                </p>
            ) : (
                <ul className="mt-12 grid gap-4">
                    {posts.map((post) => (
                        <li key={post.slug}>
                            <Link
                                href={`/blog/${post.slug}`}
                                className="group block rounded-[18px] border border-input bg-card p-7 transition-colors hover:border-primary dark:border-border dark:bg-white/[0.04] dark:hover:border-primary"
                            >
                                <time
                                    className="text-sm text-muted-foreground"
                                    dateTime={post.date}
                                >
                                    {formatDate(post.date)}
                                </time>
                                <h2 className="mt-2 text-[26px] font-semibold leading-[1.15] tracking-[-0.02em]">
                                    {post.title}
                                </h2>
                                {post.description && (
                                    <p className="mt-2 text-muted-foreground">
                                        {post.description}
                                    </p>
                                )}
                                <span className="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-link">
                                    Read post
                                    <svg
                                        className="transition-transform group-hover:translate-x-[3px]"
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        strokeWidth="2"
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M5 12h14"></path>
                                        <path d="m13 6 6 6-6 6"></path>
                                    </svg>
                                </span>
                            </Link>
                        </li>
                    ))}
                </ul>
            )}
        </BlogLayout>
    );
}
