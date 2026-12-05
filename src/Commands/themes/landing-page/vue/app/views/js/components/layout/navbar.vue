<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const appName = import.meta.env.VITE_APP_NAME || 'Leaf MVC';

// The links in the middle of the bar. Add a page by adding it to this list.
const links = [
    { href: '/#features', label: 'Features' },
    { href: '/#customers', label: 'Customers' },
    { href: '/pricing', label: 'Pricing' },
];

const page = usePage();

// The sign-in links only show when the auth scaffold is installed.
// Leaf only shares auth.permissions when leafs/auth is installed, which the auth scaffold does.
const hasAuth = computed(() => 'permissions' in (page.props.auth ?? {}));
const signedIn = computed(() => Boolean(page.props.auth?.user));

const ink =
    'inline-flex h-9 items-center rounded-md bg-foreground px-4 text-sm font-semibold text-background transition-colors hover:bg-foreground/85';
</script>

<template>
    <header class="sticky top-0 z-30 border-b bg-background/85 backdrop-blur-md">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-8 px-4 sm:px-6">
            <Link href="/" class="flex shrink-0 items-center gap-2.5">
                <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-8" />
                <span class="font-display text-xl font-semibold tracking-tight">{{ appName }}</span>
            </Link>

            <nav aria-label="Main" class="hidden items-center gap-1 md:flex">
                <!-- A link to a section of a page is a plain link, so the browser scrolls to it -->
                <component :is="link.href.includes('#') ? 'a' : Link" v-for="link in links" :key="link.href" :href="link.href"
                    class="inline-flex h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground">
                    {{ link.label }}
                </component>
            </nav>

            <div class="ml-auto flex items-center gap-2">
                <Link v-if="signedIn" href="/dashboard" :class="ink">Dashboard</Link>

                <template v-else-if="hasAuth">
                    <Link href="/auth/login"
                        class="hidden h-9 items-center rounded-md px-3 text-sm font-medium text-muted-foreground transition-colors hover:bg-accent hover:text-foreground sm:inline-flex">
                        Log in
                    </Link>
                    <Link href="/auth/register" :class="ink">Get started</Link>
                </template>

                <Link v-else href="/pricing" :class="ink">See pricing</Link>
            </div>
        </div>
    </header>
</template>
