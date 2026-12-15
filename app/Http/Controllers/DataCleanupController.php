<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\AuditLogger;
use App\Services\BackupService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class DataCleanupController extends Controller
{
    private const SCOPES = [
        'all' => 'Semua laporan',
        'older_30' => 'Laporan yang lebih lama dari 30 hari',
        'older_90' => 'Laporan yang lebih lama dari 90 hari',
        'finished' => 'Hanya laporan yang sudah selesai atau ditolak (laporan yang masih berjalan dibiarkan)',
    ];

    public function index(): View
    {
        $counts = [];

        foreach (array_keys(self::SCOPES) as $scope) {
            $counts[$scope] = $this->query($scope)->count();
        }

        return view('admin.cleanup.index', [
            'scopes' => self::SCOPES,
            'counts' => $counts,
        ]);
    }

    public function run(Request $request, BackupService $backups): RedirectResponse
    {
        $data = $request->validate([
            'scope' => ['required', Rule::in(array_keys(self::SCOPES))],
            'confirm' => ['required', 'in:HAPUS'],
            'password' => ['required', 'string'],
        ], [
            'scope.required' => 'Pilih laporan mana yang akan dihapus.',
            'confirm.required' => 'Ketik HAPUS untuk melanjutkan.',
            'confirm.in' => 'Ketik HAPUS (huruf besar semua) untuk melanjutkan.',
            'password.required' => 'Masukkan password admin untuk konfirmasi.',
        ]);

        if (! Hash::check($data['password'], (string) $request->user()->password)) {
            return back()
                ->withErrors(['password' => 'Password tidak sesuai.'])
                ->withInput($request->except('password'));
        }

        if ($this->query($data['scope'])->count() === 0) {
            return back()->with('error', 'Tidak ada laporan yang cocok dengan pilihan itu.');
        }

        // Buat backup dulu supaya data bisa dipulihkan kalau ternyata salah hapus.
        $backupFile = null;

        if ($request->boolean('make_backup')) {
            try {
                $backupFile = $backups->create(false);
            } catch (Throwable $e) {
                return back()->with('error', 'Backup gagal, penghapusan dibatalkan: ' . $e->getMessage());
            }
        }

        $deleted = 0;

        try {
            $this->query($data['scope'])->orderBy('id')->chunkById(100, function ($reports) use (&$deleted) {
                foreach ($reports as $report) {
                    foreach (['photo_before', 'photo_after'] as $column) {
                        $path = $report->{$column};

                        if ($path && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
                            Storage::disk('public')->delete($path);
                        }
                    }

                    $report->delete();
                    $deleted++;
                }
            });
        } catch (Throwable $e) {
            return back()->with('error', "Penghapusan berhenti di tengah jalan ({$deleted} laporan sudah terhapus): " . $e->getMessage());
        }

        app(AuditLogger::class)->log(
            'report.purged',
            'report',
            null,
            'Laporan dihapus massal oleh admin.',
            null,
            ['scope' => $data['scope'], 'jumlah' => $deleted, 'backup' => $backupFile]
        );

        $message = "{$deleted} laporan berhasil dihapus.";

        if ($backupFile) {
            $message .= " Backup sebelum penghapusan: {$backupFile}.";
        }

        return redirect()->route('admin.cleanup.index')->with('success', $message);
    }

    private function query(string $scope): Builder
    {
        $query = Report::query();

        return match ($scope) {
            'older_30' => $query->where('created_at', '<', now()->subDays(30)),
            'older_90' => $query->where('created_at', '<', now()->subDays(90)),
            'finished' => $query->whereIn('status', [Report::STATUS_COMPLETED, Report::STATUS_REJECTED]),
            default => $query,
        };
    }
}