@extends('layouts.auth', [
    'title' => 'Create an account',
    'heading' => 'Get started',
    'description' => 'Create your account',
])

@section('content')
    <form class="grid gap-5" action="/auth/register" method="POST">
        @csrf

        @include('components.form.field', [
            'name' => 'name',
            'placeholder' => 'Ada Mensah',
            'label' => 'Name',
            'autocomplete' => 'name',
            'value' => $name ?? '',
            'error' => $errors['name'] ?? null,
        ])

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
            'placeholder' => 'At least 8 characters',
            'label' => 'Password',
            'type' => 'password',
            'autocomplete' => 'new-password',
            'error' => $errors['password'] ?? null,
        ])

        @include('components.form.field', [
            'name' => 'confirmPassword',
            'placeholder' => 'Repeat your password',
            'label' => 'Confirm password',
            'type' => 'password',
            'autocomplete' => 'new-password',
            'error' => $errors['confirmPassword'] ?? null,
        ])

        <input type="hidden" name="invite" value="{{ request()->get('invite') ?? '' }}">

        <button type="submit"
            class="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
            Create account
        </button>
    </form>

    <p class="mt-6 text-sm text-muted-foreground">
        Already have an account?
        <a class="font-medium text-link underline-offset-4 hover:underline" href="/auth/login">Sign in</a>
    </p>
@endsection
