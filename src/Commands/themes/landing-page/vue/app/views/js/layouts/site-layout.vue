<script setup>
import { Head } from '@inertiajs/vue3';

import Footer from '@/components/layout/footer.vue';
import Navbar from '@/components/layout/navbar.vue';

defineProps({
    title: String,
    description: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <!-- The colours come from the app theme in app/views/css/app.css -->
    <div class="min-h-svh bg-background text-foreground">
        <Head :title="title">
            <meta v-if="description" head-key="description" name="description" :content="description" />
        </Head>

        <Navbar />

        <main>
            <slot />
        </main>

        <Footer />
    </div>
</template>
