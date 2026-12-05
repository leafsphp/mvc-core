<script>
    import { cn } from "@/utils";

    const { class: className, type = "text", ...props } = $props();
</script>

<input
    type={type}
    class={cn(
        "flex h-10 w-full rounded-md border border-input bg-background px-3 text-sm transition-colors dark:bg-foreground/[0.04] file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground/70 hover:border-foreground/30 focus-visible:border-ring focus-visible:outline-2 focus-visible:outline-offset-0 focus-visible:outline-ring/30 aria-invalid:border-destructive disabled:cursor-not-allowed disabled:opacity-50",
        className,
    )}
    {...props}
/>
