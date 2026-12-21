<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * Compressed PostgreSQL dump into storage/app/backups, keeping the most recent N files.
 * Scheduled daily (routes/console.php). Copy the files off-server for real disaster recovery.
 */
class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--keep=14 : Number of backups to retain}';

    protected $description = 'Create a compressed database backup and prune old ones';

    public function handle(): int
    {
        $connection = config('database.connections.'.config('database.default'));

        if (($connection['driver'] ?? null) !== 'pgsql') {
            $this->error('backup:database supports PostgreSQL only.');

            return self::FAILURE;
        }

        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory, 0700);

        $file = $directory.'/'.$connection['database'].'-'.now()->format('Ymd-His').'.dump';

        // Custom format (-Fc) is compressed and restorable with pg_restore. The password travels via the environment, never argv.
        $result = Process::timeout(1800)
            ->env(['PGPASSWORD' => (string) ($connection['password'] ?? '')])
            ->run([
                config('database.pg_dump_path', 'pg_dump'), '-Fc', '--no-owner', '--no-privileges',
                '-h', (string) $connection['host'], '-p', (string) $connection['port'], '-U', (string) $connection['username'],
                '-f', $file, (string) $connection['database'],
            ]);

        if ($result->failed() || ! is_file($file) || filesize($file) === 0) {
            @unlink($file);
            $this->error('Backup failed: '.trim($result->errorOutput() ?: 'pg_dump produced no output.'));

            return self::FAILURE;
        }

        chmod($file, 0600);

        $keep = max(1, (int) $this->option('keep'));
        collect(File::glob($directory.'/*.dump'))->sortDesc()->slice($keep)->each(fn (string $old) => File::delete($old));

        $this->info(sprintf('Backup written to %s (%s).', $file, number_format(filesize($file) / 1048576, 2).' MB'));

        return self::SUCCESS;
    }
}
