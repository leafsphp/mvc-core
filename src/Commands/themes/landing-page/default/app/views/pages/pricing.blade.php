@php
    $appName = _env('APP_NAME', 'Leaf MVC');
    $hasAuth = function_exists('auth') && is_file(AppPaths('routes') . '/_auth.php');
    $startHref = $hasAuth ? '/auth/register' : '#';

    // Sample plans so the page has a shape. Replace the names, prices and lists with your own.
    // 'yearly' is the price per month when billed for a year.
    $plans = [
        [
            'name' => 'Free',
            'text' => 'Say who this plan is for.',
            'monthly' => 0,
            'yearly' => 0,
            'features' => ['What the free plan includes', 'A limit worth stating', 'How to get help'],
        ],
        [
            'name' => 'Pro',
            'text' => 'Say who this plan is for.',
            'monthly' => 19,
            'yearly' => 15,
            'featured' => true,
            'features' => ['Everything in Free', 'The feature people upgrade for', 'A higher limit', 'Faster help'],
        ],
        [
            'name' => 'Team',
            'text' => 'Say who this plan is for.',
            'monthly' => 49,
            'yearly' => 39,
            'features' => ['Everything in Pro', 'What teams need', 'Controls for an admin', 'A named contact'],
        ],
    ];
@endphp

@extends('layouts.site', [
    'title' => "Pricing - $appName",
    'description' => 'Replace this with one sentence about your pricing.',
])

@section('content')
    <section class="mx-auto w-full max-w-6xl px-4 pb-24 pt-16 sm:px-6 sm:pt-24" x-data="{ yearly: false }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-5xl font-semibold sm:text-6xl">Say what it costs, plainly.</h1>
            <p class="mt-5 text-lg text-muted-foreground">
                One line on how pricing works. Name the free option if you have one.
            </p>

            <div class="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]"
                role="group" aria-label="Billing period">
                <button type="button" @click="yearly = false" :aria-pressed="!yearly" aria-pressed="true"
                    class="inline-flex h-9 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background">
                    Monthly
                </button>
                <button type="button" @click="yearly = true" :aria-pressed="yearly" aria-pressed="false"
                    class="inline-flex h-9 items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background">
                    Yearly
                </button>
            </div>
        </div>

        <ul class="mt-12 grid gap-4 lg:grid-cols-3">
            @foreach ($plans as $plan)
                @php $featured = $plan['featured'] ?? false; @endphp

                <li class="flex flex-col rounded-xl border p-6 sm:p-8 {{ $featured ? 'border-foreground bg-foreground text-background' : 'bg-card dark:bg-white/[0.04]' }}">
                    <h2 class="text-2xl font-semibold">{{ $plan['name'] }}</h2>
                    <p class="mt-1 {{ $featured ? 'opacity-70' : 'text-muted-foreground' }}">{{ $plan['text'] }}</p>

                    <p class="mt-8 flex items-baseline gap-2">
                        <span class="font-display text-5xl font-semibold tracking-tight tabular-nums">$<span
                                x-text="yearly ? {{ $plan['yearly'] }} : {{ $plan['monthly'] }}">{{ $plan['monthly'] }}</span></span>
                        <span class="text-sm {{ $featured ? 'opacity-70' : 'text-muted-foreground' }}">
                            a month<span x-show="yearly && {{ $plan['yearly'] }} > 0" style="display: none">, billed yearly</span>
                        </span>
                    </p>

                    <a href="{{ $startHref }}"
                        class="mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors {{ $featured ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border hover:bg-accent' }}">
                        Choose {{ $plan['name'] }}
                    </a>

                    <ul class="mt-8 grid gap-3 border-t pt-8 text-sm {{ $featured ? 'border-background/20' : '' }}">
                        @foreach ($plan['features'] as $feature)
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 size-4 shrink-0 {{ $featured ? 'text-primary' : 'text-link' }}"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ul>

        <p class="mt-10 text-center text-sm text-muted-foreground">
            Add the small print here: currency, taxes and how to cancel.
        </p>
    </section>
@endsection
