<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BackupController extends Controller
{
    public function index(BackupService $backups): View
    {
        return view('admin.backup.index', [
            'backups' => $backups->all(),
            'zipAvailable' => class_exists(\ZipArchive::class),
            'keep' => (int) config('sigap.backup_keep', 7),
        ]);
    }

    public function store(BackupService $backups): RedirectResponse
    {
        try {
            $file = $backups->create(false);
        } catch (Throwable $e) {
            return back()->with('error', 'Backup gagal: ' . $e->getMessage());
        }

        app(AuditLogger::class)->log(
            'backup.created',
            'backup',
            null,
            'Backup data dibuat dari web.',
            null,
            ['file' => $file]
        );

        return back()->with('success', 'Backup berhasil dibuat: ' . $file);
    }

    public function exportAudit(BackupService $backups): StreamedResponse|RedirectResponse
    {
        try {
            $archive = $backups->exportAuditArchive();
        } catch (Throwable $e) {
            return back()->with('error', 'Ekspor arsip audit gagal: ' . $e->getMessage());
        }

        app(AuditLogger::class)->log(
            'audit.archived',
            'audit_log',
            null,
            'Arsip audit log diekspor oleh admin.',
            null,
            [
                'file' => $archive['name'],
                'count' => $archive['count'],
                'last_hash' => $archive['last_hash'],
            ]
        );

        return Storage::disk('local')->download($archive['path'], $archive['name']);
    }

    public function download(BackupService $backups, string $file): StreamedResponse|RedirectResponse
    {
        $path = $backups->resolve($file);

        if ($path === null) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        app(AuditLogger::class)->log(
            'backup.downloaded',
            'backup',
            null,
            'File backup diunduh.',
            null,
            ['file' => $file]
        );

        return Storage::disk('local')->download($path, $file);
    }

    public function destroy(BackupService $backups, string $file): RedirectResponse
    {
        $path = $backups->resolve($file);

        if ($path === null) {
            return back()->with('error', 'File backup tidak ditemukan.');
        }

        Storage::disk('local')->delete($path);

        app(AuditLogger::class)->log(
            'backup.deleted',
            'backup',
            null,
            'File backup dihapus.',
            ['file' => $file],
            null
        );

        return back()->with('success', 'File backup dihapus.');
    }
}
