import { Link } from "@inertiajs/react";

import BlogLayout, { formatDate } from "@/layouts/blog-layout";

// The typography of the post body. The body arrives as HTML, so each rule
// names the tag it styles: headings, links, lists, images, quotes and code.
const content = [
    "mt-10 px-1 text-[17px] sm:px-10",
    "[&>*+*]:mt-5",
    "[&_h2]:mt-11 [&_h2]:text-[28px] [&_h2]:font-semibold [&_h2]:leading-[1.15] [&_h2]:tracking-[-0.02em]",
    "[&_h3]:mt-9 [&_h3]:text-[21px] [&_h3]:font-semibold [&_h3]:leading-[1.15] [&_h3]:tracking-[-0.02em]",
    "[&_a]:text-link [&_a]:underline [&_a]:underline-offset-[3px]",
    "[&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6 [&_li+li]:mt-1.5",
    "[&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-[14px]",
    "[&_blockquote]:border-l-[3px] [&_blockquote]:border-primary [&_blockquote]:pl-5 [&_blockquote]:text-muted-foreground",
    "[&_hr]:my-10 [&_hr]:border-0 [&_hr]:border-t [&_hr]:border-input dark:[&_hr]:border-border",
    "[&_code]:rounded-[6px] [&_code]:bg-primary/10 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-[0.86em] [&_code]:text-link dark:[&_code]:bg-primary/[0.14]",
    "[&_pre]:overflow-x-auto [&_pre]:rounded-[14px] [&_pre]:border [&_pre]:border-input [&_pre]:bg-[#120e0b] [&_pre]:px-[22px] [&_pre]:py-5 [&_pre]:text-sm [&_pre]:leading-[1.7] [&_pre]:text-[#f7f4ef] dark:[&_pre]:border-border",
    "[&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_pre_code]:text-[length:inherit] [&_pre_code]:text-inherit dark:[&_pre_code]:bg-transparent",
].join(" ");

const neighbour =
    "grid gap-1 rounded-[14px] border border-input bg-card px-[22px] py-5 transition-colors hover:border-primary dark:border-border dark:bg-white/[0.04] dark:hover:border-primary";

export default function BlogPost({ post, newer = null, older = null }) {
    return (
        <BlogLayout title={post.title} description={post.description}>
            <Link
                href="/blog"
                className="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
            >
                <svg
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
                    <path d="M19 12H5"></path>
                    <path d="m11 18-6-6 6-6"></path>
                </svg>
                All posts
            </Link>

            <article>
                <header className="mt-6 rounded-[18px] bg-primary/10 px-7 py-8 dark:bg-primary/[0.14] sm:px-10 sm:py-11">
                    <p className="flex flex-wrap gap-2 text-sm font-medium text-link">
                        <time dateTime={post.date}>
                            {formatDate(post.date)}
                        </time>
                        <span aria-hidden="true">&middot;</span>
                        {post.minutes} min read
                    </p>
                    <h1 className="mt-3.5 text-4xl font-semibold leading-[1.15] tracking-[-0.02em] sm:text-5xl sm:leading-[1.15]">
                        {post.title}
                    </h1>
                    {post.description && (
                        <p className="mt-3 text-lg text-muted-foreground">
                            {post.description}
                        </p>
                    )}
                </header>

                {/* post.html is made from the post's markdown on the server (Parsedown, safe mode) */}
                <div
                    className={content}
                    dangerouslySetInnerHTML={{ __html: post.html }}
                />
            </article>

            {(newer || older) && (
                <nav
                    className="mt-16 grid gap-4 border-t border-input pt-8 dark:border-border sm:grid-cols-2"
                    aria-label="More posts"
                >
                    {older && (
                        <Link
                            href={`/blog/${older.slug}`}
                            className={neighbour}
                        >
                            <span className="text-sm text-muted-foreground">
                                Previous post
                            </span>
                            <strong className="font-display text-lg font-semibold leading-[1.3] tracking-[-0.01em]">
                                {older.title}
                            </strong>
                        </Link>
                    )}
                    {newer && (
                        <Link
                            href={`/blog/${newer.slug}`}
                            className={`${neighbour} sm:col-start-2 sm:text-right`}
                        >
                            <span className="text-sm text-muted-foreground">
                                Next post
                            </span>
                            <strong className="font-display text-lg font-semibold leading-[1.3] tracking-[-0.01em]">
                                {newer.title}
                            </strong>
                        </Link>
                    )}
                </nav>
            )}
        </BlogLayout>
    );
}
