@extends('layouts.blog', [
    'title' => 'Blog',
])

@section('content')
    <h1 class="title">Blog</h1>
    <p class="lead">News and notes from the {{ _env('APP_NAME', 'Leaf MVC') }} team.</p>

    @if (count($posts) === 0)
        <p class="empty">No posts yet. Add a markdown file to app/blog to publish one.</p>
    @else
        <ul class="posts">
            @foreach ($posts as $post)
                <li>
                    <a class="post" href="/blog/{{ $post['slug'] }}">
                        <time class="muted small" datetime="{{ $post['date'] }}">{{ date('j F Y', strtotime($post['date'])) }}</time>
                        <h2>{{ $post['title'] }}</h2>
                        @if ($post['description'])
                            <p>{{ $post['description'] }}</p>
                        @endif
                        <span class="more">
                            Read post
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
