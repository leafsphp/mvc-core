<?php

namespace Leaf\Commands;

use Leaf\Commands\Concerns\CopiesScaffold;
use Leaf\Sprout\Command;

class ScaffoldAuthCommand extends Command
{
    use CopiesScaffold;

    protected $signature = 'scaffold:auth
        {--s|scaffold=default : Which scaffold to use for authentication (default/api/react/vue/svelte)}
        {--force? : Replace files that already exist in your app}';
    protected $description = 'Scaffold basic app authentication';
    protected $help = 'Create basic views, routes and controllers for authentication';

    protected function handle()
    {
        $directory = getcwd();
        $scaffold = $this->option('scaffold');

        if (!in_array($scaffold, ['default', 'api', 'react', 'vue', 'svelte'])) {
            $this->error("Invalid scaffold $scaffold. Available scaffolds are default, api, react, vue, svelte.");
            return 1;
        }

        if (\Leaf\Core::mode() === 'api') {
            $scaffold = 'api';
        } elseif (\Leaf\FS\File::exists("$directory/app/views/_inertia.blade.php")) {
            $content = \Leaf\FS\File::read("$directory/app/views/_inertia.blade.php");

            if (strpos($content, '.jsx') !== false) {
                $scaffold = 'react';
            } elseif (strpos($content, '.svelte') !== false) {
                $scaffold = 'svelte';
            } elseif (strpos($content, '.vue') !== false) {
                $scaffold = 'vue';
            }
        }

        $this->comment("Installing leaf auth using $scaffold scaffold...");

        if (!sprout()->composer()->install('leafs/auth')->isSuccessful()) {
            $this->error('Failed to install Leafs Auth package. Please run "composer require leafs/auth" manually.');
            return 1;
        }

        $kept = $this->copyScaffold(__DIR__ . '/themes/auth/' . $scaffold, getcwd());

        if (\Leaf\FS\File::exists("$directory/app/views/js/pages/welcome.jsx")) {
            sprout()->npm()->install('class-variance-authority clsx tailwind-merge lucide-react');

            \Leaf\FS\File::write("$directory/app/views/js/pages/welcome.jsx", function ($content) {
                return str_replace(
                    ['{/* <Navbar auth={auth} /> */}', '// import Navbar from'],
                    ['<Navbar auth={auth} />', 'import Navbar from'],
                    $content
                );
            });
        } elseif (\Leaf\FS\File::exists("$directory/app/views/js/pages/welcome.svelte")) {
            sprout()->npm()->install('class-variance-authority clsx tailwind-merge lucide-svelte');

            \Leaf\FS\File::write("$directory/app/views/js/pages/welcome.svelte", function ($content) {
                return str_replace(
                    ['<!-- <Navbar /> -->', '// import Navbar from'],
                    ['<Navbar auth={auth} />', 'import Navbar from'],
                    $content
                );
            });
        } elseif (\Leaf\FS\File::exists("$directory/app/views/js/pages/welcome.vue")) {
            sprout()->npm()->install('class-variance-authority clsx tailwind-merge lucide-vue-next @vueuse/core radix-vue');

            \Leaf\FS\File::write("$directory/app/views/js/pages/welcome.vue", function ($content) {
                return str_replace(
                    ['<!-- <Navbar /> -->', '// import Navbar from'],
                    ['<Navbar :auth="$page.props.auth" />', 'import Navbar from'],
                    $content
                );
            });
        }

        if ($kept) {
            $this->reportKeptFiles($kept);
        } else {
            $this->info('Authentication generated successfully.');
        }

        return 0;
    }
}
