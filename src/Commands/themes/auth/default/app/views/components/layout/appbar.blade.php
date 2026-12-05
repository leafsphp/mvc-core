{{-- The 'sidebar' variant's bar across the top: logo, app name and the account button --}}
<header class="sticky top-0 z-30 flex h-14 shrink-0 items-center gap-3 border-b bg-sidebar px-3 dark:bg-background">
    <a href="/dashboard" class="flex size-8 shrink-0 items-center justify-center" aria-label="Dashboard">
        <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-7">
    </a>

    <span class="text-muted-foreground/40" aria-hidden="true">/</span>
    <span class="truncate text-sm font-medium">{{ _env('APP_NAME', 'Leaf MVC') }}</span>

    <div class="ml-auto flex items-center gap-2">
        <a href="https://leafphp.dev/docs/" target="_blank" rel="noreferrer"
            class="hidden h-8 items-center rounded-md px-3 text-[13px] font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex">
            Docs
        </a>

        @include('components.layout.account-menu')
    </div>
</header>
