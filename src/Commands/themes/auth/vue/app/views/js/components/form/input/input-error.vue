<script setup>
defineProps({
    message: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <p v-if="message" class="text-[13px] text-destructive">
        {{ message }}
    </p>
</template>
