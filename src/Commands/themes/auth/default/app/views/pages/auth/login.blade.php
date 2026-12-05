@extends('layouts.auth', [
    'title' => 'Sign in',
    'heading' => 'Welcome back',
    'description' => 'Sign in to your account',
])

@section('content')
    <form class="grid gap-5" action="/auth/login" method="POST">
        @csrf

        @include('components.form.field', [
            'name' => 'email',
            'label' => 'Email',
            'type' => 'email',
            'autocomplete' => 'email',
            'placeholder' => 'you@example.com',
            'value' => $email ?? '',
            'error' => $errors['email'] ?? ($errors['auth'] ?? null),
        ])

        @include('components.form.field', [
            'name' => 'password',
            'placeholder' => 'Your password',
            'label' => 'Password',
            'type' => 'password',
            'autocomplete' => 'current-password',
            'error' => $errors['password'] ?? null,
        ])

        <button type="submit"
            class="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
            Sign in
        </button>
    </form>

    <p class="mt-6 text-sm text-muted-foreground">
        Don't have an account?
        <a class="font-medium text-link underline-offset-4 hover:underline" href="/auth/register">Sign up</a>
    </p>
@endsection
