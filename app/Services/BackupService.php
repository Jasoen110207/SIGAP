<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BackupService
{
    public const DIR = 'backups';
    public const NAME_PATTERN = '/^sigap-backup-\d{4}-\d{2}-\d{2}_\d{6}(-auto)?\.(zip|sql)$/';

    // Tabel sementara yang nggak perlu ikut dibackup.
    private const SKIP_TABLES = [
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'password_reset_tokens',
    ];

    /**
     * Membuat backup baru dan mengembalikan nama file-nya.
     * Backup otomatis diberi akhiran "-auto" supaya bisa dibersihkan otomatis.
     */
    public function create(bool $auto = false): string
    {
        @set_time_limit(0);

        $disk = Storage::disk('local');
        $disk->makeDirectory(self::DIR);

        if (! is_dir(storage_path('app'))) {
            mkdir(storage_path('app'), 0775, true);
        }

        $base = 'sigap-backup-' . now()->format('Y-m-d_His') . ($auto ? '-auto' : '');
        $sqlTmp = storage_path('app/backup-tmp-' . uniqid() . '.sql');

        try {
            $this->writeDatabaseDump($sqlTmp);

            if (class_exists(\ZipArchive::class)) {
                $finalName = $base . '.zip';
                $this->buildZip($disk->path(self::DIR . '/' . $finalName), $sqlTmp);
                @unlink($sqlTmp);
            } else {
                // Tanpa ekstensi zip: simpan file .sql saja.
                $finalName = $base . '.sql';
                rename($sqlTmp, $disk->path(self::DIR . '/' . $finalName));
            }
        } catch (Throwable $e) {
            @unlink($sqlTmp);

            throw $e;
        }

        return $finalName;
    }

    /**
     * Mengekspor snapshot audit_logs + manifest hash checkpoint ke ZIP/JSON.
     */
    public function exportAuditArchive(): array
    {
        $disk = Storage::disk('local');
        $archiveDir = self::DIR . '/audit-archives';
        $disk->makeDirectory($archiveDir);

        $rows = DB::table('audit_logs')->orderBy('id')->get();
        $first = $rows->first();
        $last = $rows->last();

        $manifest = [
            'exported_at' => now()->toIso8601String(),
            'total_rows' => $rows->count(),
            'first_id' => $first?->id,
            'last_id' => $last?->id,
            'first_hash' => $first?->hash ?? null,
            'last_hash' => $last?->hash ?? null,
        ];

        $jsonPayload = json_encode([
            'manifest' => $manifest,
            'records' => $rows,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $base = 'sigap-audit-' . now()->format('Y-m-d_His');

        if (class_exists(\ZipArchive::class)) {
            $fileName = $base . '.zip';
            $relativePath = $archiveDir . '/' . $fileName;
            $zipPath = $disk->path($relativePath);

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Tidak bisa membuat ZIP arsip audit.');
            }

            $zip->addFromString('audit_logs.json', (string) $jsonPayload);
            $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT));
            $zip->close();
        } else {
            $fileName = $base . '.json';
            $relativePath = $archiveDir . '/' . $fileName;
            $disk->put($relativePath, (string) $jsonPayload);
        }

        return [
            'name' => $fileName,
            'path' => $relativePath,
            'count' => $rows->count(),
            'last_hash' => $manifest['last_hash'],
        ];
    }

    /**
     * Daftar semua backup, terbaru dulu.
     */
    public function all(): array
    {
        $disk = Storage::disk('local');
        $backups = [];

        foreach ($disk->files(self::DIR) as $path) {
            $name = basename($path);

            if (! preg_match(self::NAME_PATTERN, $name)) {
                continue;
            }

            $time = $disk->lastModified($path);

            $backups[] = [
                'name' => $name,
                'size' => $this->formatSize($disk->size($path)),
                'date' => date('d/m/Y H:i', $time),
                'time' => $time,
                'auto' => str_contains($name, '-auto.'),
            ];
        }

        usort($backups, fn ($a, $b) => $b['time'] <=> $a['time']);

        return $backups;
    }

    /**
     * Validasi nama file (cegah path traversal) dan pastikan file ada.
     */
    public function resolve(string $file): ?string
    {
        if (! preg_match(self::NAME_PATTERN, $file)) {
            return null;
        }

        $path = self::DIR . '/' . $file;

        return Storage::disk('local')->exists($path) ? $path : null;
    }

    /**
     * Hapus backup otomatis yang paling lama, sisakan $keep terbaru.
     * Backup manual tidak pernah disentuh.
     */
    public function prune(int $keep): int
    {
        $keep = max($keep, 1);
        $auto = array_values(array_filter($this->all(), fn ($b) => $b['auto']));
        $deleted = 0;

        foreach (array_slice($auto, $keep) as $old) {
            Storage::disk('local')->delete(self::DIR . '/' . $old['name']);
            $deleted++;
        }

        return $deleted;
    }

    public function formatSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }

        return number_format(max($bytes, 1) / 1024, 1, ',', '.') . ' KB';
    }

    private function buildZip(string $zipPath, string $sqlPath): void
    {
        $zip = new \ZipArchive();

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak bisa membuat file ZIP.');
        }

        $zip->addFile($sqlPath, 'database.sql');

        // Untuk SQLite, sertakan juga file database mentahnya (paling gampang dipulihkan).
        $sqliteFile = $this->sqliteFile();
        if ($sqliteFile !== null) {
            $zip->addFile($sqliteFile, 'database.sqlite');
        }

        // Semua file upload (foto profil, foto laporan, dll).
        $root = rtrim(Storage::disk('s3')->path(''), '/\\');

        if (is_dir($root)) {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $item) {
                if (! $item->isFile() || $item->getFilename() === '.gitignore') {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($item->getPathname(), strlen($root) + 1));
                $zip->addFile($item->getPathname(), 'files/' . $relative);
            }
        }

        $lines = [
            'Backup SIGAP - ' . now()->toDateTimeString(),
            '',
            'Isi:',
            '- database.sql : seluruh data database (struktur + isi tabel)',
        ];

        if ($sqliteFile !== null) {
            $lines[] = '- database.sqlite : salinan file database SQLite';
        }

        $lines[] = '- files/       : seluruh file upload (isi storage/app/public)';
        $lines[] = '';
        $lines[] = 'Cara pulihkan manual:';

        if ($sqliteFile !== null) {
            $lines[] = '1. Matikan server, lalu timpa database/database.sqlite dengan file database.sqlite dari backup ini.';
        } else {
            $lines[] = '1. Import database.sql ke database (phpMyAdmin atau: mysql -u USER -p NAMA_DB < database.sql).';
        }

        $lines[] = '2. Salin isi folder files/ ke storage/app/public/.';
        $lines[] = '';
        $lines[] = 'Kolom nomor HP dan alamat tersimpan terenkripsi. Simpan APP_KEY (di file .env) secara terpisah;';
        $lines[] = 'tanpa APP_KEY yang sama, data tersebut tidak bisa dibaca setelah dipulihkan.';
        $lines[] = '';
        $lines[] = 'PERHATIAN: file ini berisi data pribadi dan hash password. Simpan dengan aman.';

        $zip->addFromString('README.txt', implode("\n", $lines));

        if (! $zip->close()) {
            throw new \RuntimeException('Gagal menyelesaikan file ZIP.');
        }
    }

    private function sqliteFile(): ?string
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            return null;
        }

        $file = DB::connection()->getDatabaseName();

        return ($file && $file !== ':memory:' && is_file($file)) ? $file : null;
    }

    private function writeDatabaseDump(string $path): void
    {
        $driver = DB::connection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            throw new \RuntimeException("Driver database '{$driver}' belum didukung untuk backup dari web.");
        }

        $isMysql = in_array($driver, ['mysql', 'mariadb'], true);
        $pdo = DB::connection()->getPdo();
        $h = fopen($path, 'w');

        if ($h === false) {
            throw new \RuntimeException('Tidak bisa menulis file sementara backup.');
        }

        fwrite($h, "-- Backup SIGAP\n-- Dibuat: " . now()->toDateTimeString() . "\n-- Driver: {$driver}\n\n");

        if ($isMysql) {
            fwrite($h, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
        } else {
            fwrite($h, "PRAGMA foreign_keys=OFF;\n\n");
        }

        foreach ($this->tableNames($isMysql) as $table) {
            if (in_array($table, self::SKIP_TABLES, true)) {
                continue;
            }

            $q = $this->quoteIdent($table, $isMysql);

            fwrite($h, "-- Tabel: {$table}\n");
            fwrite($h, "DROP TABLE IF EXISTS {$q};\n");
            fwrite($h, $this->createStatement($table, $isMysql) . ";\n");

            if (! $isMysql) {
                $indexes = DB::select(
                    "SELECT sql FROM sqlite_master WHERE type = 'index' AND tbl_name = ? AND sql IS NOT NULL",
                    [$table]
                );

                foreach ($indexes as $index) {
                    fwrite($h, $index->sql . ";\n");
                }
            }

            fwrite($h, "\n");

            $columns = null;
            $batch = [];

            foreach (DB::table($table)->cursor() as $row) {
                $row = (array) $row;

                if ($columns === null) {
                    $columns = implode(', ', array_map(fn ($c) => $this->quoteIdent($c, $isMysql), array_keys($row)));
                }

                $values = array_map(fn ($v) => $this->sqlValue($pdo, $v), array_values($row));
                $batch[] = '(' . implode(', ', $values) . ')';

                if (count($batch) >= 200) {
                    fwrite($h, "INSERT INTO {$q} ({$columns}) VALUES\n" . implode(",\n", $batch) . ";\n");
                    $batch = [];
                }
            }

            if ($batch) {
                fwrite($h, "INSERT INTO {$q} ({$columns}) VALUES\n" . implode(",\n", $batch) . ";\n");
            }

            fwrite($h, "\n");
        }

        if ($isMysql) {
            fwrite($h, "SET FOREIGN_KEY_CHECKS=1;\n");
        } else {
            fwrite($h, "PRAGMA foreign_keys=ON;\n");
        }

        fclose($h);
    }

    private function tableNames(bool $isMysql): array
    {
        if ($isMysql) {
            return array_map(
                fn ($r) => array_values((array) $r)[0],
                DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")
            );
        }

        return array_map(
            fn ($r) => $r->name,
            DB::select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name")
        );
    }

    private function createStatement(string $table, bool $isMysql): string
    {
        if ($isMysql) {
            $row = (array) DB::select('SHOW CREATE TABLE ' . $this->quoteIdent($table, true))[0];

            return $row['Create Table'] ?? array_values($row)[1];
        }

        return DB::selectOne("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ?", [$table])->sql;
    }

    private function quoteIdent(string $name, bool $isMysql): string
    {
        return $isMysql
            ? '`' . str_replace('`', '``', $name) . '`'
            : '"' . str_replace('"', '""', $name) . '"';
    }

    private function sqlValue(\PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $pdo->quote((string) $value);
    }
}
