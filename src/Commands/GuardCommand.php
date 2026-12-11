<?php

namespace Leaf\Commands;

use Leaf\Sprout\Command;

class GuardCommand extends Command
{
    protected $signature = 'guard';
    protected $description = 'Find app code that rebuilds what Leaf already ships';
    protected $help = 'Scans app/ for raw database connections, hand-rolled cookies and sessions, and request superglobals. Exits 1 when it finds any, and says what to use instead.';

    protected function handle()
    {
        $directory = getcwd() . DIRECTORY_SEPARATOR . 'app';
        $findings = \Leaf\Guard::scan($directory);

        if (!$findings) {
            $this->info('Leaf Guard: nothing in app/ rebuilds what Leaf ships.');

            return 0;
        }

        $this->writeln(\Leaf\Guard::report($findings, $directory));

        return 1;
    }
}
