---
title: Hello from your new blog
date: 2026-01-01
description: Posts are markdown files in app/blog. Edit this one or add your own.
---

Every file in `app/blog` becomes a post. The frontmatter block at the top sets the title, date and description, and everything below it is markdown.

## Writing a post

Create `app/blog/my-post.md` and start it with a frontmatter block like this one:

```
---
title: My first post
date: 2026-01-15
description: One line that shows on the blog page.
---
```

The post then appears at `/blog/my-post`. There is no database and no admin panel. Posts are files you commit with your code.

## Where things live

- `app/blog` holds the posts
- `app/views/js/pages/blog` holds the two pages
- `app/views/js/layouts/blog-layout.svelte` holds the header and footer they share

> The newest post always sits at the top of the blog page.
