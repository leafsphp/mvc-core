<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AccountMenu from '@/components/layout/account-menu.vue';
import BottomNav from '@/components/layout/bottom-nav.vue';
import Sidebar from '@/components/layout/sidebar.vue';
import Topbar from '@/components/layout/topbar.vue';

// 'sidebar' puts the menu down the left side. 'header' puts it in a bar across the top.
// A page picks one with <Layout variant="header" title="...">.
// The menu links live in app/views/js/components/layout/links.js. Both variants read them.
defineProps({
    variant: {
        type: String,
        default: 'sidebar',
    },
    title: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="min-h-svh bg-sidebar">
        <Head :title="title" />

        <template v-if="variant === 'header'">
            <Topbar />

            <main class="mx-auto w-full max-w-7xl px-4 pb-24 pt-8 sm:px-6 md:pb-16">
                <h1 class="sr-only">{{ title }}</h1>

                <slot />
            </main>
        </template>

        <template v-else>
            <Sidebar />

            <div class="lg:pl-60">
                <main class="mx-auto w-full max-w-6xl px-4 pb-24 pt-6 sm:px-8 lg:pb-12 lg:pt-10">
                    <div class="mb-8 flex items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <Link href="/dashboard" class="shrink-0 lg:hidden" aria-label="Dashboard">
                                <img src="https://leafphp.dev/logo-circle.png" alt="" class="size-9" />
                            </Link>
                            <h1 class="truncate text-3xl font-semibold lg:text-4xl">{{ title }}</h1>
                        </div>

                        <AccountMenu with-name />
                    </div>

                    <slot />
                </main>
            </div>
        </template>

        <!-- Phones get the menu as a bar along the bottom, whichever variant is in use -->
        <BottomNav :variant="variant" />
    </div>
</template>
