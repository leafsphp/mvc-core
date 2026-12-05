@extends('layouts.app-layout', [
    'title' => 'Profile settings',
])

@section('content')
    <section class="mx-auto max-w-xl rounded-xl border bg-card p-6 dark:bg-sidebar sm:p-8">
        <h1 class="text-2xl font-semibold">Profile</h1>
        <p class="mt-1 text-sm text-muted-foreground">Update your account information.</p>

        <form action="/settings/profile" method="post" class="mt-8 grid gap-5">
            @csrf
            @method('patch')

            @include('components.form.field', [
                'name' => 'name',
                'label' => 'Name',
                'autocomplete' => 'name',
                'value' => $name ?? '',
                'error' => $errors['name'] ?? ($errors['auth'] ?? null),
            ])

            @include('components.form.field', [
                'name' => 'email',
                'label' => 'Email',
                'type' => 'email',
                'autocomplete' => 'email',
                'value' => $email ?? '',
                'error' => $errors['email'] ?? ($errors['auth'] ?? null),
            ])

            <div>
                <button type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                    Update account
                </button>
            </div>
        </form>
    </section>
@endsection
