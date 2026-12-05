@extends('layouts.app-layout', [
    'title' => 'Dashboard',
    'breadcrumbs' => [
        [
            'title' => 'Dashboard',
            'href' => '/dashboard',
        ]
    ]
])

@section('content')
    <div class="p-4 md:p-6">
        <div class="rounded-lg border bg-card p-6">
            <h1 class="text-xl font-semibold">Welcome, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-muted-foreground">You're signed in.</p>
        </div>
    </div>
@endsection
