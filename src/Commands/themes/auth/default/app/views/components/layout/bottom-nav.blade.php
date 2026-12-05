<nav aria-label="Main"
    class="fixed inset-x-0 bottom-0 z-30 border-t bg-background/90 backdrop-blur-md {{ $variant === 'header' ? 'md:hidden' : 'lg:hidden' }}">
    <div class="mx-auto flex h-16 max-w-xs items-center justify-around">
        @foreach ($links as $link)
            <a href="{{ $link['href'] }}" @if ($currentPath === $link['href']) aria-current="page" @endif
                class="flex flex-col items-center gap-1 px-4 text-xs font-medium text-muted-foreground transition-colors hover:text-foreground aria-[current=page]:text-link">
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    {!! $link['icon'] !!}
                </svg>
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</nav>
