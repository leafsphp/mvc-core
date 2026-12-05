@extends('layouts.app-layout', [
    'title' => 'Dashboard',
])

@php
    $user = auth()->user();
    $firstName = explode(' ', trim($user->name ?? ''))[0] ?: 'there';

    // A short list of things a new app usually changes first.
    // Ticking one is remembered in the browser. Replace the list with your own.
    $checklist = [
        [
            'id' => 'page',
            'title' => 'Make this page yours',
            'file' => 'app/views/pages/dashboard.blade.php',
        ],
        [
            'id' => 'menu',
            'title' => 'Add a link to the menu',
            'file' => 'app/views/layouts/app-layout.blade.php',
        ],
        [
            'id' => 'theme',
            'title' => 'Change the colours',
            'file' => 'app/views/css/app.css',
        ],
    ];

    $card = 'rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:p-8';
@endphp

@section('content')
    <div class="grid gap-4 *:min-w-0 lg:grid-cols-6">
        {{-- Greeting --}}
        <section class="flex min-h-72 flex-col justify-between gap-10 rounded-xl bg-primary/10 p-6 sm:p-8 lg:col-span-4"
            x-data="{
                hour: new Date().getHours(),
                get greeting() {
                    if (this.hour < 12) return 'Good morning';
                    if (this.hour < 18) return 'Good afternoon';
                    return 'Good evening';
                },
            }">
            <p class="text-sm font-medium text-link">{{ date('l, j F') }}</p>

            <div>
                <h2 class="text-4xl font-semibold sm:text-5xl">
                    <span x-text="greeting">Welcome</span>, {{ $firstName }}.
                </h2>
                <p class="mt-3 max-w-lg text-muted-foreground">
                    You're signed in. Everything on this page is yours to change.
                </p>
            </div>
        </section>

        {{-- Account --}}
        <section class="{{ $card }} flex flex-col justify-between gap-8 lg:col-span-2" aria-labelledby="account">
            <div class="flex items-start justify-between gap-4">
                <span class="flex size-14 items-center justify-center rounded-full bg-primary font-display text-2xl font-semibold text-primary-foreground"
                    aria-hidden="true">{{ strtoupper(substr($user->name ?? '?', 0, 1)) }}</span>
                <a href="/settings/profile"
                    class="inline-flex h-8 items-center rounded-md border border-input px-3 text-[13px] font-medium transition-colors hover:border-foreground/30">
                    Edit profile
                </a>
            </div>

            <div class="min-w-0">
                <h2 id="account" class="truncate text-xl font-semibold">{{ $user->name }}</h2>
                <p class="truncate text-sm text-muted-foreground">{{ $user->email }}</p>
                @if ($user->created_at ?? null)
                    <p class="mt-4 text-sm text-muted-foreground">Joined {{ date('j F Y', strtotime($user->created_at)) }}</p>
                @endif
            </div>
        </section>

        {{-- Checklist --}}
        <section class="{{ $card }} lg:col-span-3" aria-labelledby="checklist"
            x-data="{
                done: JSON.parse(localStorage.getItem('dashboard-checklist') || '[]'),
                total: {{ count($checklist) }},
                toggle(id) {
                    this.done = this.done.includes(id) ? this.done.filter((item) => item !== id) : [...this.done, id];
                    localStorage.setItem('dashboard-checklist', JSON.stringify(this.done));
                },
            }">
            <div class="flex items-baseline justify-between gap-4">
                <h2 id="checklist" class="text-xl font-semibold">Make it yours</h2>
                <p class="text-sm tabular-nums text-muted-foreground">
                    <span x-text="done.length">0</span> of {{ count($checklist) }} done
                </p>
            </div>

            <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-accent" aria-hidden="true">
                <div class="h-full rounded-full bg-primary transition-[width] duration-300"
                    :style="`width: ${(done.length / total) * 100}%`" style="width: 0%"></div>
            </div>

            <ul class="mt-4 divide-y">
                @foreach ($checklist as $item)
                    <li>
                        <label class="flex cursor-pointer items-center gap-4 py-3.5">
                            <input type="checkbox" class="peer sr-only" :checked="done.includes('{{ $item['id'] }}')"
                                @change="toggle('{{ $item['id'] }}')">
                            <span
                                class="flex size-5 shrink-0 items-center justify-center rounded-full border border-input text-transparent transition-colors peer-checked:border-primary peer-checked:bg-primary peer-checked:text-primary-foreground peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-ring">
                                <svg class="size-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="3.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M20 6 9 17l-5-5"></path>
                                </svg>
                            </span>
                            <span class="min-w-0 transition-opacity peer-checked:opacity-50">
                                <span class="block font-medium">{{ $item['title'] }}</span>
                                <code class="block truncate font-mono text-xs text-muted-foreground">{{ $item['file'] }}</code>
                            </span>
                        </label>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- How this page is protected --}}
        <section class="flex flex-col rounded-xl bg-[#120e0b] p-6 text-[#f7f4ef] dark:border dark:bg-background sm:p-8 lg:col-span-3"
            aria-labelledby="protected">
            <h2 id="protected" class="text-xl font-semibold">Only signed-in visitors get here</h2>
            <p class="mt-2 text-sm text-[#b5aba0]">
                This route sits in a group guarded by <code class="font-mono text-xs text-[#f0955f]">auth.required</code>.
                Put a route in the same group to protect it too.
            </p>

            <pre class="mt-6 flex-1 whitespace-pre-wrap break-words font-mono text-xs leading-relaxed"><code><span class="text-[#8f867b]">// app/routes/_auth.php</span>
app()->group(<span class="text-[#f5b731]">'/dashboard'</span>, [
    <span class="text-[#f5b731]">'middleware'</span> => <span class="text-[#f0955f]">'auth.required'</span>,
    function () {
        app()->get(<span class="text-[#f5b731]">'/'</span>, <span class="text-[#f5b731]">'Auth\DashboardController@index'</span>);
    },
]);</code></pre>
        </section>
    </div>
@endsection
