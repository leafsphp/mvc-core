@extends('layouts.app-layout', [
    'title' => 'Profile settings',
])

@php
    $user = auth()->user();
@endphp

@section('content')
    <div class="grid gap-4 *:min-w-0 lg:grid-cols-6">
        {{-- Who is signed in --}}
        <div class="grid content-start gap-4 lg:col-span-2">
            <section class="rounded-xl bg-primary/10 p-6 sm:p-8" aria-label="Your account">
                <span class="flex size-20 items-center justify-center rounded-full bg-primary font-display text-4xl font-semibold text-primary-foreground"
                    aria-hidden="true">{{ strtoupper(substr($user->name ?? '?', 0, 1)) }}</span>

                <p class="mt-8 truncate font-display text-2xl font-semibold tracking-tight">{{ $user->name }}</p>
                <p class="truncate text-sm text-muted-foreground">{{ $user->email }}</p>

                @if ($user->created_at ?? null)
                    <p class="mt-6 text-sm text-muted-foreground">Joined {{ date('j F Y', strtotime($user->created_at)) }}</p>
                @endif
            </section>

            <section class="flex items-center justify-between gap-4 rounded-xl border bg-card p-6 dark:bg-white/[0.04] sm:px-8"
                aria-label="Session">
                <p class="text-sm text-muted-foreground">Done for now?</p>
                <form action="/auth/logout" method="post">
                    <button type="submit"
                        class="inline-flex h-9 items-center rounded-md border border-input px-3 text-sm font-medium transition-colors hover:border-foreground/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                        Log out
                    </button>
                </form>
            </section>
        </div>

        {{-- The form --}}
        <section class="flex flex-col rounded-xl border bg-card dark:bg-white/[0.04] lg:col-span-4" aria-labelledby="profile">
            <div class="p-6 sm:p-8">
                <h2 id="profile" class="text-2xl font-semibold">Your details</h2>
                <p class="mt-1 text-sm text-muted-foreground">Change the name and email on your account.</p>

                @if ($saved ?? false)
                    <p role="status"
                        class="mt-6 flex items-center gap-2.5 rounded-md bg-success/10 px-3.5 py-2.5 text-sm font-medium text-success">
                        <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5"></path>
                        </svg>
                        Your profile was updated.
                    </p>
                @endif
            </div>

            <form action="/settings/profile" method="post" class="flex flex-1 flex-col">
                @csrf
                @method('patch')

                <div class="grid gap-5 px-6 pb-8 sm:grid-cols-2 sm:px-8">
                    @include('components.form.field', [
                        'name' => 'name',
                        'placeholder' => 'Ada Mensah',
                        'label' => 'Name',
                        'autocomplete' => 'name',
                        'value' => $name ?? '',
                        'error' => $errors['name'] ?? ($errors['auth'] ?? null),
                    ])

                    @include('components.form.field', [
                        'name' => 'email',
                        'placeholder' => 'you@example.com',
                        'label' => 'Email',
                        'type' => 'email',
                        'autocomplete' => 'email',
                        'value' => $email ?? '',
                        'error' => $errors['email'] ?? null,
                    ])
                </div>

                <div class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t px-6 py-4 sm:px-8">
                    <p class="text-sm text-muted-foreground">You sign in with this email.</p>
                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                        Save changes
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
