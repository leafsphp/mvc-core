<script setup>
const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';
const year = new Date().getFullYear();

// The link columns. Remove a link if your app does not have that page.
const columns = [
    {
        heading: 'Product',
        links: [
            { href: '/#features', label: 'Features' },
            { href: '/#customers', label: 'Customers' },
            { href: '/pricing', label: 'Pricing' },
        ],
    },
    {
        heading: 'Resources',
        links: [
            { href: '/blog', label: 'Blog' },
            { href: '/contact', label: 'Contact' },
        ],
    },
    {
        heading: 'Legal',
        links: [
            { href: '/privacy', label: 'Privacy' },
            { href: '/terms', label: 'Terms' },
        ],
    },
];
</script>

<template>
    <footer class="border-t">
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6">
            <p class="border-b py-6 text-center text-sm text-muted-foreground">
                <span class="font-medium text-foreground">Add a line that builds trust.</span>
                Say where data is kept or who stands behind the product.
                <a href="/privacy" class="font-medium text-link underline-offset-4 hover:underline">Privacy</a>
            </p>

            <div class="grid gap-12 py-14 md:grid-cols-[2fr_3fr]">
                <div>
                    <a href="/" class="flex items-center gap-2.5">
                        <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                        <span class="font-display text-xl font-semibold tracking-tight">{{ appName }}</span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm text-muted-foreground">
                        Repeat your one-line description here, for visitors who scroll to the bottom first.
                    </p>
                </div>

                <!-- These are plain links, so a page your app does not have shows its usual "not found" page -->
                <nav aria-label="Footer" class="grid grid-cols-2 gap-8 text-sm sm:grid-cols-3">
                    <div v-for="column in columns" :key="column.heading">
                        <p class="font-medium">{{ column.heading }}</p>
                        <ul class="mt-4 grid gap-3">
                            <li v-for="link in column.links" :key="link.href">
                                <a :href="link.href" class="text-muted-foreground transition-colors hover:text-foreground">
                                    {{ link.label }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            <p class="border-t py-6 text-sm text-muted-foreground">&copy; {{ year }} {{ appName }}</p>
        </div>
    </footer>
</template>
