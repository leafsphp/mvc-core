@php
    $item = 'flex h-9 items-center gap-3 overflow-hidden rounded-md px-2.5 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-foreground aria-[current=page]:bg-accent aria-[current=page]:font-medium aria-[current=page]:text-foreground';
@endphp

{{--
    The side menu. It shows icons and labels on large screens and collapses to icons alone,
    either when the visitor closes it (the choice is remembered) or on small screens.
--}}
<nav aria-label="Main"
    class="sticky top-14 flex h-[calc(100svh-3.5rem)] w-14 shrink-0 flex-col gap-1 border-r p-2 transition-[width] duration-200 lg:w-64 lg:[.sidebar-closed_&]:w-14">
    @foreach ($links as $link)
        <a href="{{ $link['href'] }}" title="{{ $link['label'] }}" class="{{ $item }}"
            @if ($currentPath === $link['href']) aria-current="page" @endif>
            <svg class="size-[18px] shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                {!! $link['icon'] !!}
            </svg>
            <span class="whitespace-nowrap">{{ $link['label'] }}</span>
        </a>
    @endforeach

    <button type="button" title="Open or close the menu" class="{{ $item }} mt-auto hidden w-full lg:flex"
        onclick="localStorage.setItem('sidebar', document.documentElement.classList.toggle('sidebar-closed') ? 'closed' : 'open')">
        <svg class="size-[18px] shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <rect width="18" height="18" x="3" y="3" rx="2"></rect>
            <path d="M9 3v18"></path>
        </svg>
        <span class="sr-only">Open or close the menu</span>
    </button>
</nav>
