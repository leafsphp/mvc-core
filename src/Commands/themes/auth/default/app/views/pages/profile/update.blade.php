@extends('layouts.app-layout', [
    'title' => 'Profile settings',
    'breadcrumbs' => [
        [
            'title' => 'Profile settings',
            'href' => '/settings/profile',
        ],
    ],
])

@section('content')
    <div class="mx-auto w-full max-w-6xl space-y-6 px-4 py-8 md:px-8 md:py-12">
        @include('components.shared.heading-small', [
            'title' => 'Update profile',
            'description' => 'Update your account information.',
        ])

        <form action="/settings/profile" method="post" class="grid max-w-xl gap-5">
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
    </div>
@endsection
