---
title: Writing in markdown
date: 2026-01-02
description: A quick tour of what a post can contain, so you can see how each piece looks.
---

A post is plain text with a little punctuation. This one uses every piece the blog styles, so you can check how your theme handles them.

## Text

Write paragraphs as you would anywhere. Wrap words in asterisks for *emphasis* or two for **strong** text, and link to a page [like this](/blog).

## Lists

1. Numbered lists count for you
2. So you can reorder lines freely

- Bulleted lists work too
- One dash per item

## Code

Use backticks for `inline code`, and three of them for a block:

```php
app()->get('/hello', function () {
    return response()->json(['message' => 'Hello']);
});
```

## Quotes

> A line that starts with a greater-than sign becomes a quote.

That covers most posts. Delete this file when you no longer need it.
