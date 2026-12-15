<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class VerifyAuditLog extends Command
{
    protected $signature = 'sigap:audit-verify';

    protected $description = 'Periksa integritas rantai hash Log Aktivitas';

    public function handle(): int
    {
        $result = AuditLog::verifyChain();

        $this->line("Catatan terverifikasi : {$result['checked']}");

        if ($result['legacy'] > 0) {
            $this->line("Catatan lama (sebelum hash chain, tidak ikut diperiksa): {$result['legacy']}");
        }

        if ($result['ok']) {
            $this->info('Integritas log AMAN. Rantai hash utuh.');

            if ($result['head']) {
                $this->line('Hash terakhir: ' . $result['head']);
                $this->line('(Simpan hash ini di tempat terpisah untuk mendeteksi penghapusan catatan paling akhir.)');
            }

            return self::SUCCESS;
        }

        $this->error("Integritas log RUSAK pada catatan #{$result['broken_at']}.");
        $this->line($result['reason']);

        return self::FAILURE;
    }
}