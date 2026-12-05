<script>
    import { cn } from "@/utils";

    const { class: className, message, ...props } = $props();
</script>

{#if message}
    <p class={cn("text-[13px] text-destructive", className)} {...props}>
        {message}
    </p>
{/if}
