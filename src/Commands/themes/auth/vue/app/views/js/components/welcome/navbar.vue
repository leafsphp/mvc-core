<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    auth: Object,
});
</script>

<template>
    <header class="w-full py-2 max-w-7xl mx-auto px-4 flex items-center justify-between">
        <nav class="-mx-3 flex flex-1 justify-end" v-if="!auth.user">
            <Link
                class="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                href="/auth/login">Log in</Link>
            <Link
                class="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                href="/auth/register">Register</Link>
        </nav>
        <nav class="-mx-3 flex flex-1 justify-end" v-else>
            <Link
                class="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                href="/dashboard">Dashboard</Link>
        </nav>
    </header>
</template>
