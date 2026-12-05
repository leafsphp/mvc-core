@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    $hasAuth = function_exists('auth') && is_file(AppPaths('routes') . '/_auth.php');
    $startHref = $hasAuth ? '/auth/register' : '/pricing';

    // Everything on this page is placeholder copy that says what belongs in its place.
    // Replace it section by section with your own.

    $features = [
        [
            'title' => 'Name the first benefit',
            'text' => 'Say what the visitor gets, in a sentence or two. Lead with the result, then how it works.',
            'icon' => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"></path>',
        ],
        [
            'title' => 'Name the second benefit',
            'text' => 'Pick the thing people ask about most. One clear idea per card reads better than three.',
            'icon' => '<path d="M12 3 4 6v6c0 5 3.4 8 8 9 4.6-1 8-4 8-9V6z"></path><path d="m9 12 2 2 4-4"></path>',
        ],
        [
            'title' => 'Name the third benefit',
            'text' => 'Close with what sets you apart. If a number proves it, put the number here.',
            'icon' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
        ],
    ];

    $steps = [
        ['title' => 'First step', 'text' => 'Describe how someone starts. Signing up, installing or connecting an account.'],
        ['title' => 'Second step', 'text' => 'Describe what they do next, in the words they would use.'],
        ['title' => 'Third step', 'text' => 'Describe the moment it pays off. This is the outcome they came for.'],
    ];

    $questions = [
        [
            'question' => 'What question do you hear most?',
            'answer' => 'Answer it here in plain words. Two or three sentences is plenty.',
        ],
        [
            'question' => 'How much does it cost?',
            'answer' => 'Give the short answer and point to the pricing page for the detail.',
        ],
        [
            'question' => 'What happens to my data?',
            'answer' => 'Say where it is kept and who can see it. Link to your privacy policy if you have one.',
        ],
        [
            'question' => 'How do I get help?',
            'answer' => 'Say how to reach you and how soon you reply.',
        ],
    ];
@endphp

@extends('layouts.site', [
    'title' => $appName,
    'description' => 'Replace this with one sentence that describes your product. Search engines show it under your page title.',
])

@section('content')
    {{-- Hero --}}
    <section class="mx-auto w-full max-w-6xl px-4 pb-16 pt-16 text-center sm:px-6 sm:pt-24">
        <p class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-sm font-medium text-muted-foreground">
            <span class="size-1.5 rounded-full bg-primary"></span>
            Announce what is new here
        </p>

        <h1 class="mx-auto mt-6 max-w-3xl text-5xl font-semibold sm:text-7xl">
            Say what {{ $appName }} does in one line.
        </h1>
        <p class="mx-auto mt-6 max-w-xl text-lg text-muted-foreground sm:text-xl">
            Follow the headline with who it is for and what they get. Keep it short enough to read in one breath.
        </p>

        <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ $startHref }}"
                class="inline-flex h-12 items-center gap-2 rounded-md bg-primary px-6 text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                Get started
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m13 6 6 6-6 6"></path>
                </svg>
            </a>
            <a href="#features"
                class="inline-flex h-12 items-center rounded-md border px-6 text-base font-semibold transition-colors hover:bg-accent">
                See how it works
            </a>
        </div>

        {{-- Swap this box for a screenshot or a short video of your product --}}
        <div
            class="mx-auto mt-16 flex aspect-[16/9] w-full max-w-5xl items-center justify-center rounded-xl border border-dashed bg-sidebar px-6 text-muted-foreground">
            <p>Show your product here: a screenshot or a short video.</p>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="scroll-mt-16 border-t bg-sidebar">
        <div class="mx-auto w-full max-w-6xl px-4 py-20 sm:px-6 sm:py-24">
            <div class="max-w-2xl">
                <h2 class="text-4xl font-semibold sm:text-5xl">Lead with the reasons to choose you.</h2>
                <p class="mt-4 text-lg text-muted-foreground">
                    Three is a good number. Each card is one benefit, written for the person reading.
                </p>
            </div>

            <ul class="mt-12 grid gap-4 md:grid-cols-3">
                @foreach ($features as $feature)
                    <li class="rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:p-8">
                        <span class="flex size-10 items-center justify-center rounded-md bg-primary/10 text-link">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                {!! $feature['icon'] !!}
                            </svg>
                        </span>
                        <h3 class="mt-6 text-xl font-semibold">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-muted-foreground">{{ $feature['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- How it works --}}
    <section class="mx-auto w-full max-w-6xl px-4 py-20 sm:px-6 sm:py-24">
        <div class="grid gap-12 lg:grid-cols-[2fr_3fr] lg:gap-20">
            <div>
                <h2 class="text-4xl font-semibold sm:text-5xl">Show how it works.</h2>
                <p class="mt-4 text-lg text-muted-foreground">
                    Walk through the path from signing up to the result. Three steps keeps it honest.
                </p>
            </div>

            <ol class="divide-y border-y">
                @foreach ($steps as $step)
                    <li class="flex gap-6 py-6">
                        <span class="font-display text-2xl font-semibold tabular-nums text-muted-foreground/60"
                            aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3 class="text-xl font-semibold">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-muted-foreground">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Questions --}}
    <section id="faq" class="scroll-mt-16 border-t bg-sidebar">
        <div class="mx-auto w-full max-w-3xl px-4 py-20 sm:px-6 sm:py-24">
            <h2 class="text-center text-4xl font-semibold sm:text-5xl">Answer the common questions.</h2>

            <div class="mt-12 divide-y rounded-xl border bg-card dark:bg-white/[0.04]">
                @foreach ($questions as $item)
                    <details class="group px-6">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 py-5 text-lg font-medium [&::-webkit-details-marker]:hidden">
                            {{ $item['question'] }}
                            <svg class="size-5 shrink-0 text-muted-foreground transition-transform group-open:rotate-45"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14"></path>
                                <path d="M5 12h14"></path>
                            </svg>
                        </summary>
                        <p class="pb-6 text-muted-foreground">{{ $item['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Closing call to action --}}
    <section class="mx-auto w-full max-w-6xl px-4 py-20 sm:px-6 sm:py-24">
        <div class="rounded-xl bg-foreground px-6 py-16 text-center text-background sm:px-12 sm:py-20">
            <h2 class="mx-auto max-w-2xl text-4xl font-semibold sm:text-5xl">Make the offer one more time.</h2>
            <p class="mx-auto mt-4 max-w-lg text-lg opacity-70">
                Repeat the offer in a sentence, then give them the button.
            </p>
            <a href="{{ $startHref }}"
                class="mt-8 inline-flex h-12 items-center rounded-md bg-primary px-6 text-base font-semibold text-primary-foreground transition-colors hover:bg-primary/90">
                Get started
            </a>
        </div>
    </section>
@endsection
