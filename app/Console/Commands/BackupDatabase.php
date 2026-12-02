<?php

namespace App\Console\Commands;

use App\Services\AuditLogger;
use App\Services\BackupService;
use Illuminate\Console\Command;
use Throwable;

class BackupDatabase extends Command
{
    protected $signature = 'sigap:backup';

    protected $description = 'Buat backup otomatis (database + file upload) dan bersihkan backup otomatis yang lama';

    public function handle(BackupService $backups, AuditLogger $audit): int
    {
        try {
            $file = $backups->create(true);
            $deleted = $backups->prune((int) config('sigap.backup_keep', 7));
        } catch (Throwable $e) {
            $this->error('Backup gagal: ' . $e->getMessage());
            report($e);

            return self::FAILURE;
        }

        $audit->log(
            'backup.auto_created',
            'backup',
            null,
            'Backup otomatis dibuat oleh penjadwal.',
            null,
            ['file' => $file, 'dibersihkan' => $deleted]
        );

        $this->info("Backup dibuat: {$file}");

        if ($deleted > 0) {
            $this->line("Backup otomatis lama dihapus: {$deleted} file.");
        }

        return self::SUCCESS;
    }
}