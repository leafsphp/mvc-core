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
            <time class="muted small" datetime="{{ $post['date'] }}">{{ date('j F Y', strtotime($post['date'])) }}</time>
            <h1 class="title">{{ $post['title'] }}</h1>
            @if ($post['description'])
                <p class="lead">{{ $post['description'] }}</p>
            @endif
        </header>

        <div class="content">{!! $post['html'] !!}</div>
    </article>
@endsection
