<script setup>
defineProps({
    message: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <p v-if="message" class="text-sm text-destructive">
        {{ message }}
    </p>
</template>
