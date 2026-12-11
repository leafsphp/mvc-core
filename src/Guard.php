<?php

namespace Leaf;

/**
 * Leaf Guard
 * ----
 * Finds app code that rebuilds something Leaf already ships: a raw database
 * connection, hand-rolled cookies or sessions, request superglobals.
 *
 * It runs in three places so it cannot be skipped: on every request while the
 * app is in debug mode, in `php leaf guard`, and in `alchemy lint`.
 */
class Guard
{
    /** What to use instead, by rule */
    protected const ADVICE = [
        'database' => 'Leaf already connects to the database in .env. Use a model (`php leaf g:model Name`) or db() for queries, and define tables in app/database schema files (`php leaf g:schema name`, then `php leaf db:migrate`). Need a second database? Add it under `connections` in config/database.php (`php leaf config:publish database`). Guide: vendor/leafs/mvc-core/ai/references/database.md',
        'cookie' => 'Read cookies with request()->cookies(\'name\') and set them with response()->withCookie(\'name\', $value, $expires). For full options run `php leaf install cookie` and use cookie()->set(). Guide: vendor/leafs/mvc-core/ai/references/security.md',
        'session' => 'Use session()->get(\'key\') and session()->set(\'key\', $value). Run `php leaf install session` if the module is missing. Guide: vendor/leafs/mvc-core/ai/references/security.md',
        'request' => 'Read input through request(): request()->get(\'key\'), request()->body(), request()->files(\'key\'). Guide: vendor/leafs/mvc-core/ai/references/request.md',
    ];

    protected const CLASSES = [
        'pdo' => 'database',
        'mysqli' => 'database',
        'sqlite3' => 'database',
    ];

    protected const FUNCTIONS = [
        'mysqli_connect' => 'database',
        'pg_connect' => 'database',
        'setcookie' => 'cookie',
        'setrawcookie' => 'cookie',
        'session_start' => 'session',
        'session_destroy' => 'session',
        'session_regenerate_id' => 'session',
    ];

    protected const VARIABLES = [
        '$_COOKIE' => 'cookie',
        '$_SESSION' => 'session',
        '$_GET' => 'request',
        '$_POST' => 'request',
        '$_REQUEST' => 'request',
        '$_FILES' => 'request',
    ];

    /** A line carrying this comment, or the line above it, is left alone */
    protected const IGNORE = 'leaf-ignore';

    /**
     * Scan every PHP file under a directory
     * @return array<int, array{file: string, line: int, rule: string, code: string, advice: string}>
     */
    public static function scan(string $directory): array
    {
        $findings = [];

        foreach (static::files($directory) as $file) {
            foreach (static::scanFile($file) as $finding) {
                $findings[] = $finding;
            }
        }

        return $findings;
    }

    /**
     * Scan one PHP file
     * @return array<int, array{file: string, line: int, rule: string, code: string, advice: string}>
     */
    public static function scanFile(string $file): array
    {
        $source = @file_get_contents($file);

        if ($source === false || $source === '') {
            return [];
        }

        try {
            $tokens = token_get_all($source);
        } catch (\Throwable $th) {
            return [];
        }

        $lines = preg_split('/\R/', $source);
        $findings = [];
        $seen = [];
        $count = count($tokens);

        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if (!is_array($token)) {
                continue;
            }

            $rule = null;

            if ($token[0] === T_VARIABLE && isset(static::VARIABLES[$token[1]])) {
                $rule = static::VARIABLES[$token[1]];
            } elseif ($token[0] === T_NEW) {
                $next = static::neighbour($tokens, $i, 1);
                $name = is_array($next) ? strtolower(ltrim($next[1], '\\')) : '';

                if (isset(static::CLASSES[$name])) {
                    $rule = static::CLASSES[$name];
                }
            } elseif (in_array($token[0], [T_STRING, T_NAME_FULLY_QUALIFIED], true)) {
                $name = strtolower(ltrim($token[1], '\\'));

                if (isset(static::FUNCTIONS[$name]) && static::isFunctionCall($tokens, $i)) {
                    $rule = static::FUNCTIONS[$name];
                }
            }

            if ($rule === null || static::ignored($lines, $token[2])) {
                continue;
            }

            // one report per rule per line
            if (isset($seen[$rule . ':' . $token[2]])) {
                continue;
            }

            $seen[$rule . ':' . $token[2]] = true;

            $findings[] = [
                'file' => $file,
                'line' => $token[2],
                'rule' => $rule,
                'code' => trim($lines[$token[2] - 1] ?? ''),
                'advice' => static::ADVICE[$rule],
            ];
        }

        return $findings;
    }

    /**
     * Stop the request when the app's own code breaks a rule. Only runs in
     * debug mode, so production never pays for it.
     * @throws \RuntimeException
     */
    public static function enforce(string $directory): void
    {
        if (!static::enabled()) {
            return;
        }

        $findings = static::cached($directory);

        if ($findings) {
            throw new \RuntimeException(static::report($findings, $directory));
        }
    }

    /**
     * Guard is on in debug mode outside production, unless LEAF_GUARD=false
     */
    public static function enabled(): bool
    {
        $switch = static::env('LEAF_GUARD', true);

        if ($switch === false || in_array(strtolower((string) $switch), ['false', '0', 'off', 'no'], true)) {
            return false;
        }

        if (static::env('APP_ENV', 'development') === 'production') {
            return false;
        }

        return filter_var(static::env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Read once per request, so take the live value over the cached one
     */
    protected static function env(string $key, $default)
    {
        return function_exists('_envUncached') ? _envUncached($key, $default) : _env($key, $default);
    }

    /**
     * Findings as plain text, for the error page and the console
     */
    public static function report(array $findings, ?string $directory = null): string
    {
        $root = $directory ? dirname(rtrim($directory, '/\\')) . DIRECTORY_SEPARATOR : '';
        $byRule = [];

        foreach ($findings as $finding) {
            $byRule[$finding['rule']][] = $finding;
        }

        $total = count($findings);
        $out = "Leaf Guard found $total " . ($total === 1 ? 'place' : 'places') . " where this app rebuilds something Leaf already ships.\n";

        foreach ($byRule as $rule => $group) {
            $out .= "\n" . ucfirst($rule) . "\n";

            foreach ($group as $finding) {
                $file = $root && strpos($finding['file'], $root) === 0 ? substr($finding['file'], strlen($root)) : $finding['file'];
                $out .= "  $file:{$finding['line']}  {$finding['code']}\n";
            }

            $out .= '  Fix: ' . static::ADVICE[$rule] . "\n";
        }

        $out .= "\nRead AGENTS.md before changing code. If a line truly needs the raw PHP feature, end it with `// " . static::IGNORE . "` and say why.";

        return $out;
    }

    /**
     * Scan results, reused until a file under the directory changes
     */
    protected static function cached(string $directory): array
    {
        $signature = '';

        foreach (static::files($directory) as $file) {
            $signature .= $file . ':' . @filemtime($file) . ':' . @filesize($file) . ';';
        }

        $signature = md5($signature . '|' . __FILE__ . ':' . @filemtime(__FILE__));
        $cache = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'leaf-guard-' . md5($directory) . '.json';

        if (is_file($cache)) {
            $stored = json_decode((string) @file_get_contents($cache), true);

            if (is_array($stored) && ($stored['signature'] ?? null) === $signature) {
                return $stored['findings'] ?? [];
            }
        }

        $findings = static::scan($directory);

        @file_put_contents($cache, json_encode(['signature' => $signature, 'findings' => $findings]), LOCK_EX);

        return $findings;
    }

    /**
     * @return array<int, string>
     */
    protected static function files(string $directory): array
    {
        if (!is_dir($directory)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
                $files[] = $file->getPathname();
            }
        }

        sort($files);

        return $files;
    }

    /**
     * The nearest token that is not whitespace or a comment
     * @return array|string|null
     */
    protected static function neighbour(array $tokens, int $index, int $step)
    {
        for ($i = $index + $step; $i >= 0 && $i < count($tokens); $i += $step) {
            $token = $tokens[$i];

            if (is_array($token) && in_array($token[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }

            return $token;
        }

        return null;
    }

    /**
     * True for `setcookie(...)`, false for `$x->setcookie()`, `X::setcookie()`
     * and `function setcookie()`
     */
    protected static function isFunctionCall(array $tokens, int $index): bool
    {
        if (static::neighbour($tokens, $index, 1) !== '(') {
            return false;
        }

        $before = static::neighbour($tokens, $index, -1);

        if (!is_array($before)) {
            return true;
        }

        return !in_array($before[0], [T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW], true);
    }

    protected static function ignored(array $lines, int $line): bool
    {
        $current = $lines[$line - 1] ?? '';
        $above = $lines[$line - 2] ?? '';

        return strpos($current, static::IGNORE) !== false
            || (strpos($above, static::IGNORE) !== false && preg_match('/^\s*(\/\/|#|\*|\/\*)/', $above));
    }
}
