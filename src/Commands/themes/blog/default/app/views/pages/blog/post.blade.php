@extends('layouts.blog', [
    'title' => $post['title'],
    'description' => $post['description'],
])

@section('content')
    <a class="back" href="/blog">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M19 12H5"></path>
            <path d="m11 18-6-6 6-6"></path>
        </svg>
        All posts
    </a>

    <article>
        <header class="article-head">
            <p class="meta">
                <time datetime="{{ $post['date'] }}">{{ date('j F Y', strtotime($post['date'])) }}</time>
                <span aria-hidden="true">&middot;</span>
                {{ $post['minutes'] }} min read
            </p>
            <h1 class="title">{{ $post['title'] }}</h1>
            @if ($post['description'])
                <p class="lead">{{ $post['description'] }}</p>
            @endif
        </header>

        <div class="content">{!! $post['html'] !!}</div>
    </article>

    @if ($newer || $older)
        <nav class="neighbours" aria-label="More posts">
            @if ($older)
                <a class="neighbour" href="/blog/{{ $older['slug'] }}">
                    <span class="muted small">Previous post</span>
                    <strong>{{ $older['title'] }}</strong>
                </a>
            @endif
            @if ($newer)
                <a class="neighbour next" href="/blog/{{ $newer['slug'] }}">
                    <span class="muted small">Next post</span>
                    <strong>{{ $newer['title'] }}</strong>
                </a>
            @endif
        </nav>
    @endif
@endsection
