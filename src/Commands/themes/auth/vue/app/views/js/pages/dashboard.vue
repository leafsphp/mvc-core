<script setup>
import Layout from '@/layouts/app-layout.vue';
import { Head, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth?.user;
</script>

<template>
    <Head title="Dashboard" />

    <Layout variant="sidebar" :breadcrumbs="[
        {
            title: 'Dashboard',
            href: '/dashboard',
        },
    ]">
        <div class="p-4 md:p-6">
            <div class="rounded-lg border bg-card p-6">
                <h1 class="text-xl font-semibold">Welcome{{ user?.name ? `, ${user.name}` : '' }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">You're signed in.</p>
            </div>
        </div>
    </Layout>
</template>
