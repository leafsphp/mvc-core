<script setup>
import { cn } from '@/utils';
import { useVModel } from '@vueuse/core';

const props = defineProps({
    defaultValue: {
        type: [String, Number],
        default: '',
    },
    modelValue: {
        type: [String, Number],
        default: '',
    },
    class: {
        type: String,
        default: '',
    },
});

const emits = defineEmits(['update:modelValue']);

const modelValue = useVModel(props, 'modelValue', emits, {
    passive: true,
    defaultValue: props.defaultValue,
});
</script>

<template>
    <input
        v-model="modelValue"
        :class="
            cn(
                'flex h-10 w-full rounded-md border border-input bg-background px-3 text-sm transition-colors dark:bg-foreground/[0.04] file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground/70 hover:border-foreground/30 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30 aria-invalid:border-destructive disabled:cursor-not-allowed disabled:opacity-50',
                props.class,
            )
        "
    />
</template>
