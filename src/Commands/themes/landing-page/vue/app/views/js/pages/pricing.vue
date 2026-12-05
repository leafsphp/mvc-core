<script setup>
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

import Layout from '@/layouts/site-layout.vue';

// The plan buttons go to sign-up when the auth scaffold is installed.
// Leaf only shares auth.permissions when leafs/auth is installed, which the auth scaffold does.
const page = usePage();
const hasAuth = computed(() => 'permissions' in (page.props.auth ?? {}));
const startHref = computed(() => (hasAuth.value ? '/auth/register' : '#'));

// Sample plans so the page has a shape. Replace the names, prices and lists with your own.
// 'yearly' is the price per month when billed for a year.
const plans = [
    {
        name: 'Free',
        text: 'Say who this plan is for.',
        monthly: 0,
        yearly: 0,
        features: ['What the free plan includes', 'A limit worth stating', 'How to get help'],
    },
    {
        name: 'Pro',
        text: 'Say who this plan is for.',
        monthly: 19,
        yearly: 15,
        featured: true,
        features: ['Everything in Free', 'The feature people upgrade for', 'A higher limit', 'Faster help'],
    },
    {
        name: 'Team',
        text: 'Say who this plan is for.',
        monthly: 49,
        yearly: 39,
        features: ['Everything in Pro', 'What teams need', 'Controls for an admin', 'A named contact'],
    },
];

const yearly = ref(false);

const period =
    'inline-flex h-9 cursor-pointer items-center rounded-full px-4 text-sm font-medium text-muted-foreground transition-colors aria-pressed:bg-foreground aria-pressed:text-background';
</script>

<template>
    <Layout title="Pricing" description="Replace this with one sentence about your pricing.">
        <section class="mx-auto w-full max-w-6xl px-4 pb-24 pt-16 sm:px-6 sm:pt-24">
            <div class="mx-auto max-w-2xl text-center">
                <h1 class="text-5xl font-semibold sm:text-6xl">Say what it costs, plainly.</h1>
                <p class="mt-5 text-lg text-muted-foreground">One line on how pricing works. Name the free option if you have one.</p>

                <div class="mt-10 inline-flex items-center gap-1 rounded-full border bg-card p-1 dark:bg-white/[0.04]" role="group"
                    aria-label="Billing period">
                    <button type="button" :aria-pressed="!yearly" :class="period" @click="yearly = false">Monthly</button>
                    <button type="button" :aria-pressed="yearly" :class="period" @click="yearly = true">Yearly</button>
                </div>
            </div>

            <ul class="mt-12 grid gap-4 lg:grid-cols-3">
                <li v-for="plan in plans" :key="plan.name" class="flex flex-col rounded-xl border p-6 sm:p-8"
                    :class="plan.featured ? 'border-foreground bg-foreground text-background' : 'bg-card dark:bg-white/[0.04]'">
                    <h2 class="text-2xl font-semibold">{{ plan.name }}</h2>
                    <p class="mt-1" :class="plan.featured ? 'opacity-70' : 'text-muted-foreground'">{{ plan.text }}</p>

                    <p class="mt-8 flex items-baseline gap-2">
                        <span class="font-display text-5xl font-semibold tracking-tight tabular-nums">
                            ${{ yearly ? plan.yearly : plan.monthly }}
                        </span>
                        <span class="text-sm" :class="plan.featured ? 'opacity-70' : 'text-muted-foreground'">
                            a month<span v-if="yearly && plan.yearly > 0">, billed yearly</span>
                        </span>
                    </p>

                    <a :href="startHref"
                        class="mt-8 inline-flex h-11 items-center justify-center rounded-md px-5 text-sm font-semibold transition-colors"
                        :class="plan.featured ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border hover:bg-accent'">
                        Choose {{ plan.name }}
                    </a>

                    <ul class="mt-8 grid gap-3 border-t pt-8 text-sm" :class="{ 'border-background/20': plan.featured }">
                        <li v-for="feature in plan.features" :key="feature" class="flex items-start gap-3">
                            <svg class="mt-0.5 size-4 shrink-0" :class="plan.featured ? 'text-primary' : 'text-link'"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            {{ feature }}
                        </li>
                    </ul>
                </li>
            </ul>

            <p class="mt-10 text-center text-sm text-muted-foreground">Add the small print here: currency, taxes and how to cancel.</p>
        </section>
    </Layout>
</template>
