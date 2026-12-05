@php
    $errors = flash()->display('error') ?? [];
@endphp

@flash('waitlist.success')
    <div role="status" class="flex items-center gap-4 rounded-xl border bg-card p-5 text-left dark:bg-white/[0.04]">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-success/10 text-success">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"></path>
            </svg>
        </span>
        <div>
            <p class="font-medium">You're on the list.</p>
            <p class="text-sm text-muted-foreground">Watch your inbox. Your invite will arrive there.</p>
        </div>
    </div>
@else
    <form action="/waitlist" method="POST">
        @csrf

        <div
            class="flex items-center gap-2 rounded-full border border-input bg-card p-1.5 pl-5 transition-colors focus-within:border-ring dark:bg-white/[0.04]">
            <label for="email" class="sr-only">Email address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email"
                @if ($errors['email'] ?? null) aria-invalid="true" aria-describedby="email-error" @endif
                class="h-10 min-w-0 flex-1 bg-transparent text-base outline-none placeholder:text-muted-foreground/70">

            <button type="submit"
                class="inline-flex h-10 shrink-0 items-center rounded-full bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring">
                Join the waitlist
            </button>
        </div>

        @if ($errors['email'] ?? null)
            <p id="email-error" class="mt-3 text-sm text-destructive">{{ $errors['email'] }}</p>
        @else
            <p class="mt-3 text-sm text-muted-foreground">One email when we open. Nothing else.</p>
        @endif
    </form>
@endflash
