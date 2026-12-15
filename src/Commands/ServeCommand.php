<?php

namespace Leaf\Commands;

use Leaf\Sprout\Command;

class ServeCommand extends Command
{
    protected $signature = 'serve
        {--p|port=5500 : Port to run Leaf app on}
        {--t|path? : Path to your app}
        {--s|host=localhost : Your application host}
        {--c|clean? : Run PHP server without Vite/Redis/queue processes}
        {--w|no-env-watch? : Run PHP server without automatic .env file watching}
        {--classic? : Use the built-in PHP server instead of Eien}
        {--no-eien? : Same as --classic}
        {--prod? : Serve with Eien the way production does}';
    protected $description = 'Start the leaf development server';
    protected $help = 'Run your Leaf app on PHP\'s local development server';

    protected $host;
    protected $port;
    protected $path;

    /**
     * The command that starts Eien, when Eien is serving the app
     * @var string|null
     */
    protected $eien;

    /**
     * Names of what runs beside the server, for the opening screen
     * @var array<int, string>
     */
    protected $alongside = [];

    /**
     * Companion processes (vite, redis, queue worker) running beside the server
     * @var array<int, \Leaf\Sprout\Process>
     */
    protected $companions = [];

    protected function handle()
    {
        $redisDetected = class_exists('Leaf\Redis');
        $jobsDetected = class_exists('Leaf\Job') && file_exists(getcwd() . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'jobs');
        $viteDetected = (class_exists('Leaf\Vite') || file_exists(getcwd() . DIRECTORY_SEPARATOR . 'vite.config.js')) && file_exists(getcwd() . DIRECTORY_SEPARATOR . 'package.json');

        $this->port = $this->option('port');
        $this->path = $this->option('path') ?: getcwd() . DIRECTORY_SEPARATOR . 'public';
        $this->host = $this->option('host');

        if (!is_dir($this->path)) {
            $this->error("Directory {$this->path} does not exist");
            return 1;
        }

        $maxPortsToCheck = 50;
        $portsChecked = 0;

        while ($portsChecked < $maxPortsToCheck) {
            $portsChecked++;

            $socket = @fsockopen($this->host, $this->port, $errno, $errstr, 0.1);

            if ($socket) {
                fclose($socket);
                $this->writeln("  \033[90mPort {$this->port} is in use, trying " . ($this->port + 1) . "\033[0m");
                $this->port++;
            } else {
                break;
            }
        }

        if ($portsChecked >= $maxPortsToCheck) {
            $this->error("Could not find an available port after $maxPortsToCheck attempts");
            return 1;
        }

        if (\Leaf\FS\File::exists(getcwd() . '/.env')) {
            \Leaf\FS\File::write(getcwd() . '/.env', function ($content) {
                $content = preg_replace('/APP_URL=(.*)/', "APP_URL=http://{$this->host}:{$this->port}", $content);
                $content = preg_replace('/APP_PORT=(.*)/', "APP_PORT={$this->port}", $content);

                return $content;
            });
        }

        $this->eien = $this->prepareEien();

        if (!$this->option('clean') && !($this->eien && $this->option('prod'))) {
            if ($viteDetected) {
                $this->alongside[] = 'Vite';
                $this->startCompanion('vite', 'npm run dev', '0;35');
            }

            if ($redisDetected) {
                $this->startRedisIfNeeded();
            }

            if ($jobsDetected) {
                $this->alongside[] = 'queue worker';
                $this->startCompanion('queue', 'php leaf queue:work', '0;33');
            }
        }

        $this->banner();

        $watchEnv = !$this->option('no-env-watch') && file_exists(getcwd() . DIRECTORY_SEPARATOR . '.env');

        $exitCode = $watchEnv ? $this->runServerWithEnvWatch() : $this->runServer();

        foreach ($this->companions as $companion) {
            $companion->stop();
        }

        return $exitCode;
    }

    /**
     * The lines printed above the server's own output
     */
    protected function banner(): void
    {
        $version = class_exists('Composer\\InstalledVersions') && \Composer\InstalledVersions::isInstalled('leafs/leaf')
            ? \Composer\InstalledVersions::getPrettyVersion('leafs/leaf')
            : null;

        $arrow = "  \033[32m➜\033[0m  ";
        $open = $this->host === '0.0.0.0' || $this->host === '::';
        $displayHost = $open ? 'localhost' : $this->host;

        if ($this->eien) {
            $engine = "Eien \033[90m(" . ($this->option('prod') ? 'production mode' : 'worker mode, restarts when files change') . ")\033[0m";
        } else {
            $engine = "PHP's built-in server";
        }

        $this->writeln("\n  \033[1;32mLeaf MVC\033[0m" . ($version ? " \033[90m$version\033[0m" : '') . "\n");
        $this->writeln("$arrow\033[1mLocal:\033[0m    \033[36mhttp://{$displayHost}:{$this->port}\033[0m");

        if ($open && ($lanIp = $this->detectLanIp())) {
            $this->writeln("$arrow\033[1mNetwork:\033[0m  \033[36mhttp://{$lanIp}:{$this->port}\033[0m");
        }

        $this->writeln("$arrow\033[1mEngine:\033[0m   $engine");

        if ($this->alongside) {
            $this->writeln("$arrow\033[1mWith:\033[0m     " . implode(', ', $this->alongside));
        }

        if (!$open) {
            $this->writeln("  \033[90m➜  Network:  leaf serve --host=0.0.0.0\033[0m");
        }

        if ($this->eien) {
            $this->writeln("  \033[90m➜  Classic:  leaf serve --classic\033[0m");
        }

        $this->writeln("\n  \033[90mPress Ctrl+C to stop\033[0m\n");
    }

    /**
     * Both servers end up printing one line per request: the time, status,
     * method and path. PHP's built-in server prints three lines of its own
     * for each, and Eien sends a JSON line. Everything else is let through.
     */
    protected function serverOutput(): callable
    {
        $carry = '';
        $held = null;

        // a request line from the built-in server waits here for its time,
        // which arrives on the next line, and is printed without one if none comes
        $flush = function (?float $took = null) use (&$held) {
            if ($held !== null) {
                echo $held . ($took === null ? '' : "  \033[90m" . number_format($took * 1000, 1) . "ms\033[0m") . "\n";
                $held = null;
            }
        };

        return function ($type, $buffer) use (&$carry, &$held, $flush) {
            $lines = explode("\n", $carry . $buffer);
            $carry = array_pop($lines);

            foreach ($lines as $line) {
                $line = rtrim($line, "\r");

                if (strpos($line, 'leaf-serve-took ') === 0) {
                    $flush((float) substr($line, 16));

                    continue;
                }

                $flush();

                // Eien reports each request as one JSON line
                if (($line[0] ?? '') === '{' && ($entry = json_decode($line, true)) && isset($entry['request'], $entry['status'])) {
                    $color = $entry['status'] >= 500 ? 31 : ($entry['status'] >= 400 ? 33 : 32);
                    $took = isset($entry['duration']) ? "  \033[90m" . number_format($entry['duration'] * 1000, 1) . "ms\033[0m" : '';

                    echo "  \033[90m" . date('H:i:s', (int) ($entry['ts'] ?? time())) . "\033[0m  \033[{$color}m{$entry['status']}\033[0m  " . str_pad($entry['request']['method'] ?? '', 6) . " {$entry['request']['uri']}$took\n";

                    continue;
                }

                if (preg_match('/^\[\w+ \w+ +\d+ (\d\d:\d\d:\d\d) \d+\] (.*)$/', $line, $stamped)) {
                    [, $time, $rest] = $stamped;

                    if (preg_match('/ (Accepted|Closing)$/', $rest) || strpos($rest, 'Closed without sending a request') !== false || strpos($rest, 'Development Server') !== false) {
                        continue;
                    }

                    if (preg_match('/\[(\d{3})\]: (\w+) (.*)$/', $rest, $request)) {
                        $color = $request[1] >= 500 ? 31 : ($request[1] >= 400 ? 33 : 32);

                        $held = "  \033[90m$time\033[0m  \033[{$color}m{$request[1]}\033[0m  " . str_pad($request[2], 6) . " {$request[3]}";

                        continue;
                    }

                    $line = "  \033[90m$time\033[0m  $rest";
                }

                echo "$line\n";
            }
        };
    }

    /**
     * Best-effort LAN IP detection for the Network line. Returns null when
     * the machine's address cannot be determined confidently.
     */
    protected function detectLanIp(): ?string
    {
        if (function_exists('socket_create')) {
            $socket = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);

            if ($socket) {
                @socket_connect($socket, '8.8.8.8', 53);
                @socket_getsockname($socket, $ip);
                socket_close($socket);

                if (!empty($ip) && $ip !== '0.0.0.0' && strpos($ip, '127.') !== 0) {
                    return $ip;
                }
            }
        }

        $ip = gethostbyname(gethostname());

        if (filter_var($ip, FILTER_VALIDATE_IP) && strpos($ip, '127.') !== 0) {
            return $ip;
        }

        return null;
    }

    /**
     * Run the PHP server in the foreground until it exits
     */
    protected function runServer(): int
    {
        $server = sprout()
            ->process($this->buildPhpServerCommand())
            ->setTimeout(null);

        $server->start($this->serverOutput());

        while ($server->isRunning()) {
            usleep(50000); // short, so request lines show as they happen
            $this->pumpCompanions();
        }

        $this->pumpCompanions();

        return (int) $server->getExitCode();
    }

    /**
     * Run the PHP server, restarting it whenever .env changes.
     * A plain mtime poll: no node, no npx, works the same on Windows.
     */
    protected function runServerWithEnvWatch(): int
    {
        $envFile = getcwd() . DIRECTORY_SEPARATOR . '.env';

        // the APP_URL rewrite above already touched .env in this process:
        // drop the stat cache or the first poll sees a stale mtime and
        // restarts the server immediately
        clearstatcache(true, $envFile);
        $lastMtime = @filemtime($envFile);

        while (true) {
            $server = sprout()
                ->process($this->buildPhpServerCommand())
                ->setTimeout(null);

            $server->start($this->serverOutput());

            $restart = false;

            while ($server->isRunning()) {
                usleep(50000); // short, so request lines show as they happen

                $this->pumpCompanions();

                clearstatcache(true, $envFile);
                $mtime = @filemtime($envFile);

                if ($mtime !== false && $lastMtime !== false && $mtime !== $lastMtime) {
                    $lastMtime = $mtime;
                    $restart = true;
                    $this->writeln("  \033[90m.env changed, restarting the server\033[0m");
                    $server->stop();

                    break;
                }

                $lastMtime = $mtime === false ? $lastMtime : $mtime;
            }

            if (!$restart) {
                return (int) $server->getExitCode();
            }
        }
    }

    /**
     * Flush any buffered companion output through their prefixed callbacks.
     * Output callbacks only fire when a process object's pipes are read —
     * an untouched companion never prints a single line
     */
    protected function pumpCompanions()
    {
        foreach ($this->companions as $companion) {
            $companion->isRunning();
        }
    }

    /**
     * Start a companion process with prefixed output
     */
    protected function startCompanion(string $name, string $command, string $color)
    {
        $process = sprout()->process($command)->setTimeout(null);

        $process->start($this->prefixedEcho($name, $color));

        $this->companions[] = $process;

        return $process;
    }

    /**
     * Output callback that tags every line with a colored [name] label.
     * Process output arrives in arbitrary chunks — multi-line buffers and
     * split lines both — so lines are reassembled before tagging, else
     * only a chunk's first line gets the label and the rest float loose
     */
    protected function prefixedEcho(string $name, string $color): callable
    {
        $carry = '';

        return function ($type, $buffer) use ($name, $color, &$carry) {
            $carry .= $buffer;
            $lines = explode("\n", $carry);
            $carry = array_pop($lines); // an unterminated line waits for its chunk

            foreach ($lines as $line) {
                echo "  \033[{$color}m[$name]\033[0m $line\n";
            }
        };
    }

    /**
     * Start a local redis server when one isn't already reachable
     */
    protected function startRedisIfNeeded()
    {
        $redisHost = _env('REDIS_HOST', '127.0.0.1');
        $redisPort = _env('REDIS_PORT', 6379);

        if (strpos($redisHost, 'tls://') !== false || strpos($redisHost, 'rediss://') !== false) {
            $this->alongside[] = 'Redis (managed)';

            return;
        }

        $socket = @fsockopen($redisHost, (int) $redisPort, $errno, $errstr, 0.5);

        if ($socket) {
            fclose($socket);
            $this->alongside[] = 'Redis (already running)';

            return;
        }

        $this->alongside[] = 'Redis';

        \Leaf\FS\Directory::create(getcwd() . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'database');
        $this->startCompanion('redis', 'redis-server --dir ' . escapeshellarg('storage' . DIRECTORY_SEPARATOR . 'database'), '0;31');
    }

    /**
     * Eien serves the app once it is installed (leaf create --eien or
     * leaf install eien), unless --classic asks for PHP's built-in server.
     * Returns the command to run, or null to stay on the built-in server.
     */
    protected function prepareEien(): ?string
    {
        if ($this->option('classic') || $this->option('no-eien') || !class_exists('Leaf\Eien\Runner') || !\Leaf\Eien\Runtime::supported()) {
            return null;
        }

        try {
            $command = \Leaf\Eien\Runner::command([
                'root' => getcwd(),
                'docroot' => $this->path,
                'port' => $this->port,
                'host' => $this->host,
                'prod' => (bool) $this->option('prod'),
                'requests' => true,
            ], function (string $line) {
                $this->writeln("  \033[90m$line\033[0m");
            });
        } catch (\Throwable $e) {
            $this->writeln("  \033[90mEien could not start ({$e->getMessage()}), using PHP's built-in server\033[0m");

            return null;
        }

        return $command;
    }

    /**
     * Build PHP server command with proper escaping for the platform
     */
    protected function buildPhpServerCommand()
    {
        $prefix = DIRECTORY_SEPARATOR === '\\' ? '' : 'exec ';

        if ($this->eien) {
            return $prefix . $this->eien;
        }

        // the timer is skipped when the machine already prepends a file of its own
        $timer = ini_get('auto_prepend_file') ? '' : ' -d auto_prepend_file=' . escapeshellarg(__DIR__ . '/Concerns/serve-timer.php');

        return "{$prefix}php$timer -S {$this->host}:{$this->port} -t " . escapeshellarg($this->path);
    }
}
