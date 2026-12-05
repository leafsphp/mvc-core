<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown } from 'lucide-vue-next';

defineProps({
    withName: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const initial = computed(() => (user.value?.name || '?').charAt(0).toUpperCase());

const open = ref(false);
const menu = ref(null);

const close = () => {
    open.value = false;
};

const closeOnOutsideClick = (event) => {
    if (menu.value && !menu.value.contains(event.target)) {
        close();
    }
};

const closeOnEscape = (event) => {
    if (event.key === 'Escape') {
        close();
    }
};

onMounted(() => {
    document.addEventListener('click', closeOnOutsideClick);
    document.addEventListener('keydown', closeOnEscape);
});

onBeforeUnmount(() => {
    document.removeEventListener('click', closeOnOutsideClick);
    document.removeEventListener('keydown', closeOnEscape);
});
</script>

<template>
    <div ref="menu" class="relative shrink-0">
        <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
            class="flex items-center gap-2.5 rounded-full p-1 text-left transition-colors hover:bg-accent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ring"
            :class="withName ? 'sm:pr-3' : ''">
            <span class="sr-only">Account menu</span>
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-semibold text-primary-foreground"
                aria-hidden="true">{{ initial }}</span>

            <template v-if="withName">
                <span class="hidden max-w-40 truncate text-sm font-medium sm:block" aria-hidden="true">{{ user.name }}</span>
                <ChevronDown class="hidden size-4 shrink-0 text-muted-foreground sm:block" aria-hidden="true" />
            </template>
        </button>

        <div v-if="open" role="menu"
            class="absolute right-0 top-full z-50 mt-2 w-60 rounded-xl border bg-popover p-1.5 text-sm text-popover-foreground shadow-lg">
            <div class="px-2.5 py-2">
                <p class="truncate font-medium">{{ user.name }}</p>
                <p class="truncate text-xs text-muted-foreground">{{ user.email }}</p>
            </div>

            <div class="-mx-1.5 my-1 h-px bg-border"></div>

            <Link role="menuitem" href="/settings/profile" @click="close"
                class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent">
                Profile settings
            </Link>
            <a role="menuitem" href="https://leafphp.dev/docs/" target="_blank" rel="noreferrer"
                class="flex items-center rounded-md px-2.5 py-2 transition-colors hover:bg-accent">
                Documentation
            </a>

            <div class="-mx-1.5 my-1 h-px bg-border"></div>

            <Link method="post" as="button" href="/auth/logout" role="menuitem"
                class="flex w-full items-center rounded-md px-2.5 py-2 text-left transition-colors hover:bg-accent">
                Log out
            </Link>
        </div>
    </div>
</template>
