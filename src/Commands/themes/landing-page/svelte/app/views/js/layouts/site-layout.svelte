<script>
    import Footer from "@/components/layout/footer.svelte";
    import Navbar from "@/components/layout/navbar.svelte";

    const { title, description, children } = $props();

    const appName = import.meta.env.VITE_APP_NAME || "Leaf MVC";
</script>

<svelte:head>
    <title>{title ?? appName}</title>
    {#if description}
        <meta name="description" content={description} />
    {/if}
</svelte:head>

<!--
    The bar and footer every page of the site shares. The colours come from
    the app theme in app/views/css/app.css.
-->
<div class="bg-background text-foreground">
    <Navbar {appName} />

    <main>
        {@render children()}
    </main>

    <Footer {appName} />
</div>
