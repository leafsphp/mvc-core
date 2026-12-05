@php
    // Add a page to the sidebar by adding it to this list.
    $links = [
        [
            'href' => '/dashboard',
            'label' => 'Dashboard',
            'icon' => '<rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect>',
        ],
        [
            'href' => '/settings/profile',
            'label' => 'Profile settings',
            'icon' => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle>',
        ],
    ];

    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $item = 'flex h-8 items-center gap-3 overflow-hidden rounded-md px-2 text-sm text-muted-foreground transition-colors hover:bg-accent hover:text-foreground aria-[current=page]:bg-accent aria-[current=page]:font-medium aria-[current=page]:text-foreground';
@endphp

<nav aria-label="Main"
    class="sticky top-12 flex h-[calc(100svh-3rem)] shrink-0 flex-col gap-1 border-r p-2 transition-[width] duration-200"
    :class="expanded ? 'w-52' : 'w-12'">
    @foreach ($links as $link)
        <a href="{{ $link['href'] }}" title="{{ $link['label'] }}" class="{{ $item }}"
            @if ($currentPath === $link['href']) aria-current="page" @endif>
            <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                {!! $link['icon'] !!}
            </svg>
            <span class="whitespace-nowrap">{{ $link['label'] }}</span>
        </a>
    @endforeach

    <button type="button" @click="expanded = !expanded" :aria-expanded="expanded"
        class="{{ $item }} mt-auto w-full" :title="expanded ? 'Collapse sidebar' : 'Expand sidebar'">
        <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="18" height="18" x="3" y="3" rx="2"></rect>
            <path d="M9 3v18"></path>
        </svg>
        <span class="whitespace-nowrap" x-text="expanded ? 'Collapse' : 'Expand'">Expand</span>
    </button>
</nav>
