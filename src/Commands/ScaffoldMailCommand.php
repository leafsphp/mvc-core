<?php

namespace Leaf\Commands;

use Leaf\Commands\Concerns\CopiesScaffold;
use Leaf\Sprout\Command;

class ScaffoldMailCommand extends Command
{
    use CopiesScaffold;

    protected $signature = 'scaffold:mail
        {--force? : Replace files that already exist in your app}';
    protected $description = 'Install leaf mail and setup mail config';
    protected $help = 'Install leaf mail and setup mail config';

    protected function handle()
    {
        $this->comment('Installing leaf mail...');

        if (!sprout()->composer()->install('leafs/mail')->isSuccessful()) {
            $this->error('Failed to install leafs/mail. Please run "composer require leafs/mail" manually.');

            return 1;
        }

        $this->comment('Setting up leaf mail...');

        $kept = $this->copyScaffold(__DIR__ . '/themes/mail', getcwd());

        if ($kept) {
            $this->reportKeptFiles($kept);
        } else {
            $this->info('Leaf mail installed successfully!');
        }

        return 0;
    }
}
