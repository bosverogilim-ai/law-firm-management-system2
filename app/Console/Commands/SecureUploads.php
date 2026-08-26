<?php

namespace App\Console\Commands;

use App\Support\PrivateFiles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SecureUploads extends Command
{
    protected $signature = 'uploads:secure {--dry-run : List what would move without touching any files}';

    protected $description = 'Move confidential uploads out of the public web root onto the private disk';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $public = Storage::disk(PrivateFiles::LEGACY_DISK);
        $private = Storage::disk(PrivateFiles::DISK);

        $moved = 0;
        $skipped = 0;
        $failed = 0;

        foreach (PrivateFiles::DIRECTORIES as $directory) {
            $files = $public->files($directory);

            if ($files === []) {
                continue;
            }

            $this->line("<info>{$directory}</info> — " . count($files) . ' file(s)');

            foreach ($files as $path) {
                if ($private->exists($path)) {
                    // Already relocated by an earlier run; drop the exposed copy.
                    if (! $dryRun && ! $public->delete($path)) {
                        $this->error("  could not remove public copy: {$path}");
                        $failed++;
                        continue;
                    }
                    $this->line("  <comment>already private, removed public copy</comment> {$path}");
                    $skipped++;
                    continue;
                }

                if ($dryRun) {
                    $this->line("  would move {$path}");
                    $moved++;
                    continue;
                }

                $stream = $public->readStream($path);
                if ($stream === null || $private->writeStream($path, $stream) === false) {
                    $this->error("  FAILED to copy {$path} — left in place");
                    $failed++;
                    continue;
                }

                // Only unlink once the private copy is confirmed on disk.
                if (! $private->exists($path)) {
                    $this->error("  FAILED to verify {$path} — left in place");
                    $failed++;
                    continue;
                }

                $public->delete($path);
                $this->line("  moved {$path}");
                $moved++;
            }
        }

        $this->newLine();

        if ($dryRun) {
            $this->info("Dry run: {$moved} file(s) would move, {$skipped} already private.");
            return self::SUCCESS;
        }

        $this->info("Moved {$moved} file(s). {$skipped} already private. {$failed} failed.");

        if ($failed > 0) {
            $this->warn('Some files could not be moved and are STILL publicly reachable. Check permissions and re-run.');
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
