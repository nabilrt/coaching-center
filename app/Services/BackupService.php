<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BackupService
{
    protected string $dir = 'backups';

    protected function config(): array
    {
        $conn = config('database.default');

        return config("database.connections.$conn");
    }

    /**
     * Create a mysqldump into storage/app/backups and record it.
     */
    public function create(string $type = 'manual'): Backup
    {
        $db = $this->config();
        Storage::disk('local')->makeDirectory($this->dir);

        $filename = 'backup_'.$db['database'].'_'.now()->format('Ymd_His').'.sql';
        $relative = $this->dir.'/'.$filename;
        $fullPath = Storage::disk('local')->path($relative);

        $command = [
            $this->binary('mysqldump'),
            '--host='.$db['host'],
            '--port='.$db['port'],
            '--user='.$db['username'],
        ];
        if (! empty($db['password'])) {
            $command[] = '--password='.$db['password'];
        }
        $command[] = '--single-transaction';
        $command[] = '--routines';
        $command[] = '--no-tablespaces';
        $command[] = $db['database'];

        $process = new Process($command);
        $process->setTimeout(300);

        $handle = fopen($fullPath, 'w');
        $process->run(function ($type, $buffer) use ($handle) {
            if ($type === Process::OUT) {
                fwrite($handle, $buffer);
            }
        });
        fclose($handle);

        if (! $process->isSuccessful()) {
            @unlink($fullPath);
            throw new \RuntimeException('Backup failed: '.$process->getErrorOutput());
        }

        return Backup::create([
            'filename' => $filename,
            'disk' => 'local',
            'path' => $relative,
            'size' => filesize($fullPath) ?: 0,
            'type' => $type,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Restore the database from a .sql file path.
     */
    public function restoreFromFile(string $fullPath): void
    {
        if (! is_file($fullPath)) {
            throw new \RuntimeException('Backup file not found.');
        }

        $db = $this->config();

        $command = [
            $this->binary('mysql'),
            '--host='.$db['host'],
            '--port='.$db['port'],
            '--user='.$db['username'],
        ];
        if (! empty($db['password'])) {
            $command[] = '--password='.$db['password'];
        }
        $command[] = $db['database'];

        $process = new Process($command);
        $process->setTimeout(300);
        $process->setInput(fopen($fullPath, 'r'));
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException('Restore failed: '.$process->getErrorOutput());
        }
    }

    /**
     * Resolve a binary, honouring an optional configured path.
     */
    protected function binary(string $name): string
    {
        $custom = config('database.dump.dump_binary_path');
        if ($custom) {
            return rtrim($custom, '/').'/'.$name;
        }

        return $name;
    }
}
