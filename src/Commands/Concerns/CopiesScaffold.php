<?php

namespace Leaf\Commands\Concerns;

/**
 * Copies a scaffold's files into an app without silently skipping the ones already there.
 *
 * A command using this needs a `--force` option in its signature.
 */
trait CopiesScaffold
{
    /**
     * Copy a scaffold into the app.
     *
     * Files the app already has are left alone unless --force was passed,
     * in which case they are replaced. Only files the scaffold ships are ever removed.
     *
     * @return array<int, string> The files that were left alone, relative to the app
     */
    protected function copyScaffold(string $theme, string $directory): array
    {
        $existing = $this->existingFiles($theme, $directory);

        if ($this->option('force')) {
            foreach ($existing as $file) {
                unlink("$directory/$file");
            }

            $existing = [];
        }

        \Leaf\FS\Directory::copy(
            $theme,
            $directory,
            ['recursive' => true]
        );

        return $existing;
    }

    /**
     * Tell the user which files were left alone and how to replace them
     *
     * @param array<int, string> $files
     */
    protected function reportKeptFiles(array $files): void
    {
        $this->comment('These files already exist and were left as they are:');

        foreach ($files as $file) {
            $this->writeln("  $file");
        }

        $this->writeln('Run the command again with <comment>--force</comment> to replace them.');
    }

    /**
     * The scaffold's files that are already present in the app, relative to the app
     *
     * @return array<int, string>
     */
    protected function existingFiles(string $theme, string $directory): array
    {
        $existing = [];

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($theme, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            $relative = ltrim(substr($file->getPathname(), strlen($theme)), '/\\');

            if (is_file("$directory/$relative")) {
                $existing[] = $relative;
            }
        }

        sort($existing);

        return $existing;
    }
}
