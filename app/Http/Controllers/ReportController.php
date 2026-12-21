<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportStatusNotification;
use App\Services\AuditLogger;
use App\Services\SigapMlService;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    private function storageDisk(): string
    {
        return config('filesystems.default', 's3');
    }

    public function index(Request $request): View
    {
        return match ($request->user()->role) {
            'admin' => $this->adminDashboard(),
            'petugas' => $this->petugasDashboard($request),
            default => $this->wargaDashboard($request),
        };
    }

    private function wargaDashboard(Request $request): View
    {
        $categories = Category::where(function ($q) {
            $q->where('is_active', true)->orWhere('is_other', true);
        })
            ->orderBy('is_other')
            ->orderBy('name')
            ->get();

        $selectedStatus = $request->query('status', 'semua');
        $validStatuses = ['semua', 'verifikasi', 'proses', 'selesai', 'ditolak'];

        if (! in_array($selectedStatus, $validStatuses, true)) {
            $selectedStatus = 'semua';
        }

        $reportsQuery = Report::with(['category', 'petugas:id,name,photo'])
            ->where('user_id', $request->user()->id);

        if ($selectedStatus === 'verifikasi') {
            $reportsQuery->where('status', Report::STATUS_PENDING);
        } elseif ($selectedStatus === 'proses') {
            $reportsQuery->whereIn('status', [Report::STATUS_VALIDATED, Report::STATUS_IN_PROGRESS]);
        } elseif ($selectedStatus === 'selesai') {
            $reportsQuery->where('status', Report::STATUS_COMPLETED);
        } elseif ($selectedStatus === 'ditolak') {
            $reportsQuery->where('status', Report::STATUS_REJECTED);
        }

        $reports = $reportsQuery
            ->latest()
            ->paginate(4)
            ->withQueryString();

        $statusCounts = Report::where('user_id', $request->user()->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $tabCounts = [
            'semua' => (int) Report::where('user_id', $request->user()->id)->count(),
            'verifikasi' => (int) ($statusCounts[Report::STATUS_PENDING] ?? 0),
            'proses' => (int) (($statusCounts[Report::STATUS_VALIDATED] ?? 0) + ($statusCounts[Report::STATUS_IN_PROGRESS] ?? 0)),
            'selesai' => (int) ($statusCounts[Report::STATUS_COMPLETED] ?? 0),
            'ditolak' => (int) ($statusCounts[Report::STATUS_REJECTED] ?? 0),
        ];

        return view('dashboard.warga', compact('categories', 'reports', 'selectedStatus', 'tabCounts'));
    }

    private function adminDashboard(): View
    {
        $counts = Report::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $kpi = [
            'total' => (int) $counts->sum(),
            'pending' => (int) ($counts[Report::STATUS_PENDING] ?? 0),
            'processing' => (int) (($counts[Report::STATUS_VALIDATED] ?? 0) + ($counts[Report::STATUS_IN_PROGRESS] ?? 0)),
            'completed' => (int) ($counts[Report::STATUS_COMPLETED] ?? 0),
            'rejected' => (int) ($counts[Report::STATUS_REJECTED] ?? 0),
            'avg_rating' => round((float) Report::whereNotNull('rating')->avg('rating'), 1),
        ];

        $pendingReports = Report::with(['user', 'category', 'petugas:id,name,photo'])
            ->where('status', Report::STATUS_PENDING)
            ->oldest()
            ->paginate(10);

        $queuedReports = Report::with(['user', 'category'])
            ->where('status', Report::STATUS_VALIDATED)
            ->whereNull('petugas_id')
            ->oldest()
            ->take(20)
            ->get();

        $petugasList = User::query()
            ->with('category:id,name')
            ->where('role', User::ROLE_PETUGAS)
            ->where('is_active', true)
            ->withCount([
                'handledReports as active_tasks_count' => fn ($q) => $q->where('status', Report::STATUS_IN_PROGRESS),
            ])
            ->orderBy('active_tasks_count')
            ->orderBy('name')
            ->get();

        $petugasByCategory = $petugasList->groupBy('category_id');

        $coveredCategoryIds = $petugasList
            ->pluck('category_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $categoryRecap = Category::withCount([
            'reports',
            'reports as completed_count' => fn ($q) => $q->where('status', Report::STATUS_COMPLETED),
            'petugas',
        ])
            ->withAvg('reports', 'rating')
            ->orderBy('name')
            ->get();

        $promotedCategories = Category::where('is_promoted', true)
            ->orderBy('is_active')
            ->orderByDesc('id')
            ->get();

        $latestReviews = Report::with(['user:id,name', 'category', 'petugas:id,name,photo'])
            ->whereNotNull('rating')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $chart = $this->buildChartData($counts, $categoryRecap);

        $mapReports = Report::with(['category:id,name', 'user:id,name', 'petugas:id,name,photo'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest('id')
            ->get()
            ->map(fn (Report $report): array => [
                'lat' => (float) $report->latitude,
                'lng' => (float) $report->longitude,
                'code' => $report->report_code,
                'category' => $report->category?->name ?? 'Tanpa kategori',
                'title' => $report->title,
                'location' => $report->location,
                'status' => $report->status,
                'status_label' => $report->status_label,
                'pelapor' => $report->user?->name ?? 'Warga',
                'date' => $report->created_at->format('d/m/Y'),
                'print_url' => route('admin.reports.print-single', $report),
            ])
            ->values();

        $allReportsForPrint = Report::with(['category:id,name', 'user:id,name'])
            ->latest('id')
            ->get(['id', 'title', 'category_id', 'user_id', 'created_at']);

        return view('dashboard.admin', compact(
            'kpi',
            'pendingReports',
            'queuedReports',
            'petugasList',
            'petugasByCategory',
            'coveredCategoryIds',
            'categoryRecap',
            'promotedCategories',
            'latestReviews',
            'chart',
            'mapReports',
            'allReportsForPrint'
        ));
    }

    public function activateCategory(Category $category): RedirectResponse
    {
        $category->update(['is_active' => true]);

        app(AuditLogger::class)->log(
            'category.activated',
            'category',
            $category->id,
            "Kategori '{$category->name}' diaktifkan oleh admin.",
            ['is_active' => false],
            ['is_active' => true]
        );

        return back()->with('success', "Kategori '{$category->name}' berhasil diaktifkan.");
    }

    public function adminReports(Request $request): View
    {
        $query = Report::with(['user', 'category', 'petugas:id,name,photo'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $reports = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.laporan.index', compact('reports', 'categories'));
    }

    public function destroy(Report $report): RedirectResponse
    {
        $reportId = $report->id;
        $oldData = [
            'title' => $report->title,
            'status' => $report->status,
            'category_id' => $report->category_id,
            'user_id' => $report->user_id,
        ];

        $this->deleteReportPhotos($report);
        $report->delete();

        app(AuditLogger::class)->log(
            'report.deleted',
            'report',
            $reportId,
            'Laporan dihapus oleh admin.',
            $oldData,
            null
        );

        return back()->with('success', 'Laporan #' . $reportId . ' berhasil dihapus.');
    }

    private function buildChartData(Collection $statusCounts, Collection $categoryRecap): array
    {
        $start = now()->startOfMonth()->subMonths(5);

        $months = [];
        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            $months[$month->format('Y-m')] = [
                'label' => $month->locale('id')->translatedFormat('M Y'),
                'completed' => 0,
                'processing' => 0,
                'pending' => 0,
                'rejected' => 0,
            ];
        }

        $rows = Report::where('created_at', '>=', $start)->get(['status', 'created_at']);

        foreach ($rows as $row) {
            $key = $row->created_at->format('Y-m');

            if (! isset($months[$key])) {
                continue;
            }

            $bucket = match ($row->status) {
                Report::STATUS_COMPLETED => 'completed',
                Report::STATUS_VALIDATED, Report::STATUS_IN_PROGRESS => 'processing',
                Report::STATUS_REJECTED => 'rejected',
                default => 'pending',
            };

            $months[$key][$bucket]++;
        }

        $months = array_values($months);

        return [
            'months' => array_column($months, 'label'),
            'monthly' => [
                'completed' => array_column($months, 'completed'),
                'processing' => array_column($months, 'processing'),
                'pending' => array_column($months, 'pending'),
                'rejected' => array_column($months, 'rejected'),
            ],
            'status' => [
                (int) ($statusCounts[Report::STATUS_PENDING] ?? 0),
                (int) (($statusCounts[Report::STATUS_VALIDATED] ?? 0) + ($statusCounts[Report::STATUS_IN_PROGRESS] ?? 0)),
                (int) ($statusCounts[Report::STATUS_COMPLETED] ?? 0),
                (int) ($statusCounts[Report::STATUS_REJECTED] ?? 0),
            ],
            'categories' => [
                'labels' => $categoryRecap->pluck('name')->values()->all(),
                'total' => $categoryRecap->pluck('reports_count')->map(fn ($v) => (int) $v)->values()->all(),
                'completed' => $categoryRecap->pluck('completed_count')->map(fn ($v) => (int) $v)->values()->all(),
            ],
        ];
    }

    private function petugasDashboard(Request $request): View
    {
        $user = $request->user();
        $category = $user->category;

        if (! $category) {
            return view('dashboard.petugas', [
                'category' => null,
                'queueReports' => collect(),
                'myReports' => collect(),
                'teamReports' => collect(),
                'completedReports' => collect(),
                'completedToday' => 0,
            ]);
        }

        $queueReports = Report::with(['user:id,name', 'petugas:id,name,photo'])
            ->where('category_id', $category->id)
            ->where('status', Report::STATUS_VALIDATED)
            ->whereNull('petugas_id')
            ->oldest()
            ->get();

        $myReports = Report::with(['user:id,name', 'petugas:id,name,photo'])
            ->where('category_id', $category->id)
            ->where('status', Report::STATUS_IN_PROGRESS)
            ->where('petugas_id', $user->id)
            ->oldest()
            ->get();

        $teamReports = Report::with(['user:id,name', 'petugas:id,name,photo'])
            ->where('category_id', $category->id)
            ->where('status', Report::STATUS_IN_PROGRESS)
            ->where(fn ($q) => $q->whereNull('petugas_id')->orWhere('petugas_id', '!=', $user->id))
            ->oldest()
            ->get();

        $completedReports = Report::with(['user:id,name', 'petugas:id,name,photo'])
            ->where('category_id', $category->id)
            ->where('status', Report::STATUS_COMPLETED)
            ->latest('updated_at')
            ->paginate(3, ['*'], 'riwayat_page')
            ->withQueryString();

        $completedToday = Report::where('category_id', $category->id)
            ->where('status', Report::STATUS_COMPLETED)
            ->whereDate('updated_at', today())
            ->count();

        return view('dashboard.petugas', compact(
            'category',
            'queueReports',
            'myReports',
            'teamReports',
            'completedReports',
            'completedToday'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'other_category_note' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo_before' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $selectedCategory = Category::find($data['category_id']);
        if ($selectedCategory?->is_other && blank($data['other_category_note'] ?? null)) {
            return back()->withInput()->withErrors([
                'other_category_note' => 'Tuliskan usulan kategori jika memilih Lainnya.',
            ]);
        }

        $data['other_category_note'] = $selectedCategory?->is_other
            ? trim((string) $data['other_category_note'])
            : null;
        $data['photo_before'] = $request->file('photo_before')->store('reports/before', $this->storageDisk());
        $data['user_id'] = $request->user()->id;
        $data['status'] = Report::STATUS_PENDING;

        $report = Report::create($data);

        $user = $request->user();
        $categoryName = $report->category?->name ?? 'kategori terkait';
        $message = "*SIGAP*\n\nLaporan *{$report->title}* pada kategori *{$categoryName}* telah diterima dengan nomor tiket *#{$report->id}*.\n\nStatus saat ini: *Menunggu Verifikasi Admin*.\nTerima kasih atas partisipasi Anda dalam menjaga lingkungan.";
        WhatsAppService::sendMessage($user?->phone, $message);

        $this->sendEmail(
            $user,
            "Laporan #{$report->id} diterima",
            'Laporan Anda sudah kami terima dan sedang menunggu verifikasi admin.',
            [
                "Nomor tiket: #{$report->id}",
                "Judul: {$report->title}",
                "Kategori: {$categoryName}",
                'Status saat ini: Menunggu Verifikasi.',
            ]
        );

        app(AuditLogger::class)->log(
            'report.created',
            'report',
            $report->id,
            'Laporan dibuat oleh warga.',
            null,
            [
                'title' => $report->title,
                'category_id' => $report->category_id,
                'other_category_note' => $report->other_category_note,
                'location' => $report->location,
            ]
        );

        return redirect()->route('dashboard')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->canBeEditedByWarga((int) $request->user()->id), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'other_category_note' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'photo_before' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $selectedCategory = Category::find($data['category_id']);
        if ($selectedCategory?->is_other && blank($data['other_category_note'] ?? null)) {
            return back()->withInput()->withErrors([
                'other_category_note' => 'Tuliskan usulan kategori jika memilih Lainnya.',
            ]);
        }

        $wasRejected = $report->status === Report::STATUS_REJECTED;
        $oldValues = $report->only(['title', 'category_id', 'other_category_note', 'description', 'location', 'status', 'rejection_note']);
        $diskName = $this->storageDisk();

        if ($request->hasFile('photo_before')) {
            if ($report->photo_before) {
                $clean = preg_replace('#^/?(storage|public)/#', '', ltrim($report->photo_before, '/'));
                if (Storage::disk($diskName)->exists($clean)) {
                    Storage::disk($diskName)->delete($clean);
                }
            }
            $data['photo_before'] = $request->file('photo_before')->store('reports/before', $diskName);
        } else {
            unset($data['photo_before']);
        }

        $data['other_category_note'] = $selectedCategory?->is_other
            ? trim((string) $data['other_category_note'])
            : null;
        $data['status'] = Report::STATUS_PENDING;
        $data['rejection_note'] = null;

        $report->update($data);

        app(AuditLogger::class)->log(
            $wasRejected ? 'report.appealed' : 'report.updated_by_warga',
            'report',
            $report->id,
            $wasRejected ? 'Laporan diperbaiki & diajukan ulang oleh warga.' : 'Laporan diperbarui oleh warga.',
            $oldValues,
            $report->only(['title', 'category_id', 'other_category_note', 'description', 'location', 'status'])
        );

        return back()->with(
            'success',
            $wasRejected
                ? 'Laporan #' . $report->id . ' berhasil diajukan ulang untuk diverifikasi admin.'
                : 'Laporan #' . $report->id . ' berhasil diperbarui.'
        );
    }

    public function destroyByWarga(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->canBeEditedByWarga((int) $request->user()->id), 403);

        $reportId = $report->id;
        $oldData = $report->only(['title', 'category_id', 'status']);

        $this->deleteReportPhotos($report);
        $report->delete();

        app(AuditLogger::class)->log(
            'report.deleted_by_warga',
            'report',
            $reportId,
            'Laporan dihapus oleh warga.',
            $oldData,
            null
        );

        return back()->with('success', 'Laporan #' . $reportId . ' berhasil dihapus.');
    }

    public function verify(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:validate,reject'],
            'petugas_id' => ['nullable', 'integer', 'exists:users,id'],
            'rejection_note' => [
                'required_if:action,reject',
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'rejection_note.required_if' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($report->status !== Report::STATUS_PENDING) {
            return back()->with('error', 'Hanya laporan berstatus PENDING yang dapat diverifikasi.');
        }

        $report->loadMissing(['category', 'user']);

        if ($data['action'] === 'validate') {
            $hasPetugas = User::where('role', User::ROLE_PETUGAS)
                ->where('category_id', $report->category_id)
                ->where('is_active', true)
                ->exists();

            if (! $hasPetugas) {
                return back()->with(
                    'error',
                    'Belum ada petugas untuk kategori "'
                    . $report->category->name
                    . '". Tambahkan petugas terlebih dahulu.'
                );
            }

            $assignedPetugas = null;
            if (! empty($data['petugas_id'])) {
                $assignedPetugas = User::where('id', (int) $data['petugas_id'])
                    ->where('role', User::ROLE_PETUGAS)
                    ->where('category_id', $report->category_id)
                    ->where('is_active', true)
                    ->first();

                if (! $assignedPetugas) {
                    return back()->with('error', 'Petugas yang dipilih tidak valid untuk kategori ini.');
                }
            }

            $oldStatus = $report->status;

            $report->update([
                'status' => $assignedPetugas ? Report::STATUS_IN_PROGRESS : Report::STATUS_VALIDATED,
                'petugas_id' => $assignedPetugas?->id,
                'rejection_note' => null,
            ]);

            $this->promoteOtherCategoryIfThresholdReached($report, 5);

            $verifiedAt = now();

            try {
                Log::info('SIGAP ETA: Memulai prediksi.', ['report_id' => $report->id]);

                $mlResult = app(SigapMlService::class)->predict([
                    'complaint_type' => $report->category->name,
                    'descriptor' => $report->title . ' - ' . $report->description,
                    'borough' => 'Unknown',
                    'created_at' => $report->created_at->toIso8601String(),
                    'verified_at' => $verifiedAt->toIso8601String(),
                ]);

                $prediction = $mlResult['prediction'] ?? null;

                if (
                    ($mlResult['success'] ?? false) === true
                    && is_array($prediction)
                    && isset(
                        $prediction['total_duration_hours'],
                        $prediction['remaining_hours'],
                        $prediction['estimated_completion_at']
                    )
                ) {
                    $report->update([
                        'eta_total_hours' => $prediction['total_duration_hours'],
                        'eta_remaining_hours' => $prediction['remaining_hours'],
                        'eta_estimated_completion_at' => Carbon::parse($prediction['estimated_completion_at']),
                        'eta_model_version' => $mlResult['model_version'] ?? null,
                        'eta_prediction_status' => $mlResult['prediction_status'] ?? 'shadow_only',
                        'eta_predicted_at' => now(),
                    ]);
                }
            } catch (Throwable $e) {
                Log::error('SIGAP ETA: Gagal menjalankan prediksi.', [
                    'report_id' => $report->id,
                    'error' => $e->getMessage(),
                ]);
            }

            $statusText = $assignedPetugas
                ? "Sedang Dikerjakan oleh {$assignedPetugas->name}"
                : 'Menunggu Petugas (Antrean)';

            $userMessage = "*BangGapp-*\n\n"
                . "Nomor Laporan: #{$report->id}\n"
                . "Judul: {$report->title}\n\n"
                . "Laporan Anda telah *DIVERIFIKASI*.\n\n"
                . "Status: *{$statusText}*\n\n";

            if ($report->eta_estimated_completion_at) {
                $estimatedDate = $report->eta_estimated_completion_at
                    ->timezone('Asia/Jakarta')
                    ->format('d-m-Y H:i');

                $userMessage .= "*ESTIMASI PENYELESAIAN (BERDASARKAN MACHINE LEARNING)*\n"
                    . "Perkiraan selesai: {$estimatedDate} WIB\n\n";
            }

            WhatsAppService::sendMessage($report->user?->phone, $userMessage);

            if ($assignedPetugas) {
                $petugasMessage = "*SIGAP - TUGAS DITUGASKAN*\n\n"
                    . "Nomor Laporan: #{$report->id}\n"
                    . "Judul: {$report->title}\n"
                    . "Kategori: {$report->category->name}\n"
                    . "Lokasi: {$report->location}\n\n"
                    . "Status: *Ditugaskan ke Anda*\n";
                WhatsAppService::sendMessage($assignedPetugas->phone, $petugasMessage);
            } else {
                $petugasList = User::where('role', User::ROLE_PETUGAS)
                    ->where('category_id', $report->category_id)
                    ->where('is_active', true)
                    ->get();

                foreach ($petugasList as $petugas) {
                    $petugasMessage = "*SIGAP - TUGAS BARU*\n\n"
                        . "Nomor Laporan: #{$report->id}\n"
                        . "Judul: {$report->title}\n"
                        . "Kategori: {$report->category->name}\n"
                        . "Lokasi: {$report->location}\n\n"
                        . "Status: *Menunggu Diambil Petugas*\n";
                    WhatsAppService::sendMessage($petugas->phone, $petugasMessage);
                }
            }

            app(AuditLogger::class)->log(
                'report.validated',
                'report',
                $report->id,
                $assignedPetugas
                    ? "Laporan disetujui & ditugaskan ke {$assignedPetugas->name}."
                    : 'Laporan disetujui dan ditahan di antrean petugas.',
                ['status' => $oldStatus, 'petugas_id' => null],
                ['status' => $report->status, 'petugas_id' => $assignedPetugas?->id]
            );

            return back()->with(
                'success',
                $assignedPetugas
                    ? "Laporan #{$report->id} disetujui & ditugaskan ke {$assignedPetugas->name}."
                    : "Laporan #{$report->id} disetujui dan ditahan di antrean kategori {$report->category->name}."
            );
        }

        $oldStatus = $report->status;

        $report->update([
            'status' => Report::STATUS_REJECTED,
            'rejection_note' => $data['rejection_note'],
        ]);

        $rejectMessage = "*SIGAP - INFORMASI LAPORAN*\n\n"
            . "Laporan *{$report->title}* telah *DITOLAK* oleh Admin.\n\n"
            . "Alasan: {$data['rejection_note']}\n\n"
            . "Silakan periksa detail laporan Anda.";

        WhatsAppService::sendMessage($report->user?->phone, $rejectMessage);

        app(AuditLogger::class)->log(
            'report.rejected',
            'report',
            $report->id,
            'Laporan ditolak oleh admin.',
            ['status' => $oldStatus],
            ['status' => $report->status, 'rejection_note' => $data['rejection_note']]
        );

        return back()->with('success', 'Laporan #' . $report->id . ' ditolak (REJECTED).');
    }

    public function assignPetugas(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'petugas_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ($report->status !== Report::STATUS_VALIDATED || $report->petugas_id !== null) {
            return back()->with('error', 'Hanya laporan di antrean (VALIDATED tanpa petugas) yang dapat ditugaskan.');
        }

        $report->loadMissing(['category', 'user']);

        $petugas = User::where('id', (int) $data['petugas_id'])
            ->where('role', User::ROLE_PETUGAS)
            ->where('category_id', $report->category_id)
            ->where('is_active', true)
            ->first();

        if (! $petugas) {
            return back()->with('error', 'Petugas tidak valid atau berbeda kategori.');
        }

        $updated = Report::whereKey($report->id)
            ->where('status', Report::STATUS_VALIDATED)
            ->whereNull('petugas_id')
            ->update([
                'status' => Report::STATUS_IN_PROGRESS,
                'petugas_id' => $petugas->id,
            ]);

        if ($updated === 0) {
            return back()->with('error', 'Laporan sudah diambil atau ditugaskan ke petugas lain.');
        }

        WhatsAppService::sendMessage(
            $petugas->phone,
            "*SIGAP - TUGAS DITUGASKAN*\n\nLaporan *{$report->title}* (#{$report->id}) di {$report->location} ditugaskan kepada Anda."
        );

        WhatsAppService::sendMessage(
            $report->user?->phone,
            "*SIGAP*\n\nLaporan *{$report->title}* (#{$report->id}) kini ditangani oleh petugas *{$petugas->name}*."
        );

        app(AuditLogger::class)->log(
            'report.assigned',
            'report',
            $report->id,
            "Laporan ditugaskan ke {$petugas->name} oleh admin.",
            ['status' => Report::STATUS_VALIDATED, 'petugas_id' => null],
            ['status' => Report::STATUS_IN_PROGRESS, 'petugas_id' => $petugas->id]
        );

        return back()->with('success', "Laporan #{$report->id} berhasil ditugaskan ke {$petugas->name}.");
    }

    private function normalizeOtherCategoryNote(?string $note): string
    {
        $text = mb_strtolower(trim((string) $note));
        if ($text === '') {
            return '';
        }

        $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+/u', ' ', trim($text)) ?? trim($text);

        $synonyms = [
            'lampu pju mati' => 'lampu jalan mati',
            'lampu mati' => 'lampu jalan mati',
            'pju mati' => 'lampu jalan mati',
            'sampah menumpuk' => 'tumpukan sampah',
            'jalan berlubang' => 'jalan rusak',
            'got mampet' => 'saluran air tersumbat',
            'selokan mampet' => 'saluran air tersumbat',
        ];

        return $synonyms[$text] ?? $text;
    }

    private function promoteOtherCategoryIfThresholdReached(Report $report, int $threshold = 5): void
    {
        $rawNote = trim((string) $report->other_category_note);
        if ($rawNote === '') {
            return;
        }

        $targetKey = $this->normalizeOtherCategoryNote($rawNote);
        if ($targetKey === '') {
            return;
        }

        DB::transaction(function () use ($report, $rawNote, $targetKey, $threshold) {
            $candidates = Report::whereNotNull('other_category_note')
                ->whereIn('status', [
                    Report::STATUS_VALIDATED,
                    Report::STATUS_IN_PROGRESS,
                    Report::STATUS_COMPLETED,
                ])
                ->lockForUpdate()
                ->get(['id', 'other_category_note']);

            $matchedCount = 0;
            foreach ($candidates as $candidate) {
                if ($this->normalizeOtherCategoryNote($candidate->other_category_note) === $targetKey) {
                    $matchedCount++;
                }
            }

            if ($matchedCount < $threshold || ($matchedCount % $threshold) !== 0) {
                return;
            }

            $alreadyExists = Category::get(['id', 'name'])->contains(
                fn (Category $cat): bool => $this->normalizeOtherCategoryNote($cat->name) === $targetKey
            );

            if ($alreadyExists) {
                return;
            }

            $candidateName = mb_convert_case($targetKey, MB_CASE_TITLE, 'UTF-8');
            $created = Category::create([
                'name' => $candidateName,
                'description' => "Usulan otomatis dari {$matchedCount} laporan terverifikasi (contoh: \"{$rawNote}\", menunggu assign petugas).",
                'is_active' => false,
                'is_other' => false,
                'is_promoted' => true,
            ]);

            app(AuditLogger::class)->log(
                'category.auto_promoted',
                'category',
                $created->id,
                "Draft kategori '{$candidateName}' dibuat otomatis setelah {$matchedCount} laporan.",
                null,
                [
                    'source_report_id' => $report->id,
                    'normalized_key' => $targetKey,
                    'matched_count' => $matchedCount,
                    'threshold' => $threshold,
                ]
            );
        });
    }

    private function deleteReportPhotos(Report $report): void
    {
        $diskName = $this->storageDisk();

        foreach ([$report->photo_before, $report->photo_after] as $photoPath) {
            if (! $photoPath) {
                continue;
            }
            $cleanPath = preg_replace('#^/?(storage|public)/#', '', ltrim($photoPath, '/'));
            if (Storage::disk($diskName)->exists($cleanPath)) {
                Storage::disk($diskName)->delete($cleanPath);
            }
        }
    }

    public function startWork(Request $request, Report $report): RedirectResponse
    {
        $petugas = $request->user();
        $this->authorizeCategory($petugas, $report);

        $claimed = Report::whereKey($report->id)
            ->where('status', Report::STATUS_VALIDATED)
            ->whereNull('petugas_id')
            ->update([
                'status' => Report::STATUS_IN_PROGRESS,
                'petugas_id' => $petugas->id,
            ]);

        if ($claimed === 0) {
            return back()->with('error', 'Laporan ini sudah diambil petugas lain atau tidak tersedia.');
        }

        $message = "*SIGAP*\n\nLaporan *{$report->title}* sedang dalam proses pengerjaan oleh petugas *{$petugas->name}*.\n\nStatus saat ini: *Sedang Dikerjakan*.";
        WhatsAppService::sendMessage($report->user?->phone, $message);

        $this->sendEmail($report->user, "Laporan #{$report->id} sedang dikerjakan", "Petugas {$petugas->name} sedang mengerjakan laporan Anda.", [
            "Judul: {$report->title}",
            'Status saat ini: Sedang Dikerjakan.',
        ]);

        app(AuditLogger::class)->log('report.claimed', 'report', $report->id, 'Laporan diambil oleh petugas.', null, [
            'status' => Report::STATUS_IN_PROGRESS,
            'petugas_id' => $petugas->id,
        ]);

        return back()->with('success', 'Laporan #' . $report->id . ' kini Anda kerjakan.');
    }

    public function releaseWork(Request $request, Report $report): RedirectResponse
    {
        $petugas = $request->user();
        $this->authorizeCategory($petugas, $report);

        $data = $request->validate([
            'release_note' => ['nullable', 'string', 'max:1000'],
            'suspected_false' => ['nullable', 'boolean'],
        ]);

        $oldStatus = $report->status;
        $oldPetugas = $report->petugas_id;
        $isFalseFlag = (bool) ($data['suspected_false'] ?? false);

        $note = trim((string) ($data['release_note'] ?? ''));
        if ($note === '') {
            $note = $isFalseFlag
                ? 'Eskalasi petugas: terindikasi laporan palsu / tidak valid, mohon ditinjau admin.'
                : 'Dikembalikan oleh petugas untuk ditinjau ulang admin.';
        } elseif ($isFalseFlag && ! str_contains(mb_strtolower($note), 'palsu')) {
            $note = '[Indikasi Palsu] ' . $note;
        }

        $released = Report::whereKey($report->id)
            ->where('status', Report::STATUS_IN_PROGRESS)
            ->where('petugas_id', $petugas->id)
            ->update([
                'status' => Report::STATUS_PENDING,
                'petugas_id' => null,
                'rejection_note' => $note,
            ]);

        if ($released === 0) {
            return back()->with('error', 'Hanya petugas yang mengambil laporan yang dapat melepasnya.');
        }

        $report->refresh();
        app(AuditLogger::class)->log(
            $isFalseFlag ? 'report.flagged_false_by_petugas' : 'report.released_to_admin',
            'report',
            $report->id,
            $isFalseFlag ? 'Laporan dieskalasikan sebagai indikasi palsu oleh petugas.' : 'Laporan dikembalikan ke admin.',
            [
                'status' => $oldStatus,
                'petugas_id' => $oldPetugas,
            ],
            [
                'status' => $report->status,
                'petugas_id' => $report->petugas_id,
                'rejection_note' => $report->rejection_note,
                'reporter_user_id' => $report->user_id,
            ]
        );

        return back()->with(
            'success',
            $isFalseFlag
                ? 'Laporan #' . $report->id . ' ditandai indikasi palsu dan dikirim ke Admin untuk ditinjau.'
                : 'Laporan #' . $report->id . ' dikembalikan ke Admin untuk ditinjau.'
        );
    }

    public function completeWork(Request $request, Report $report): RedirectResponse
    {
        $petugas = $request->user();
        $this->authorizeCategory($petugas, $report);

        $data = $request->validate([
            'photo_after' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'executor_name' => ['required', 'string', 'max:100'],
            'executor_note' => ['required', 'string', 'max:2000'],
        ]);

        if ($report->status !== Report::STATUS_IN_PROGRESS || $report->petugas_id !== $petugas->id) {
            return back()->with('error', 'Laporan tidak dapat diselesaikan oleh akun ini.');
        }

        $report->update([
            'photo_after' => $request->file('photo_after')->store('reports/after', $this->storageDisk()),
            'executor_name' => $data['executor_name'],
            'executor_note' => $data['executor_note'],
            'status' => Report::STATUS_COMPLETED,
        ]);

        $dashboardUrl = route('dashboard');
        WhatsAppService::sendMessage($report->user?->phone, "*SIGAP*\n\nLaporan *{$report->title}* telah *SELESAI*.\nLink: *{$dashboardUrl}*");

        $this->sendEmail($report->user, "Laporan #{$report->id} selesai dikerjakan", 'Laporan Anda sudah selesai dikerjakan.', [
            "Judul: {$report->title}",
            "Dikerjakan oleh: {$data['executor_name']}",
        ]);

        app(AuditLogger::class)->log('report.completed', 'report', $report->id, 'Laporan selesai dikerjakan.', null, [
            'status' => Report::STATUS_COMPLETED,
            'executor_name' => $data['executor_name'],
            'petugas_id' => $petugas->id,
        ]);

        return back()->with('success', 'Laporan #' . $report->id . ' ditandai selesai.');
    }

    private function authorizeCategory(User $petugas, Report $report): void
    {
        abort_unless(
            $petugas->category_id !== null && $report->category_id === $petugas->category_id,
            403,
            'Laporan ini bukan bagian dari kategori pekerjaan Anda.'
        );
    }

    public function rate(Request $request, Report $report): RedirectResponse
    {
        abort_unless($report->user_id === $request->user()->id, 403, 'Ini bukan laporan Anda.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($report->status !== Report::STATUS_COMPLETED) {
            return back()->with('error', 'Rating hanya dapat diberikan pada laporan yang sudah selesai.');
        }

        if ($report->rating !== null) {
            return back()->with('error', 'Anda sudah memberi rating untuk laporan ini.');
        }

        $report->update([
            'rating' => $data['rating'],
            'review' => $data['review'] ?? null,
        ]);

        app(AuditLogger::class)->log('report.rated', 'report', $report->id, 'Warga memberi penilaian.', null, [
            'rating' => $data['rating'],
            'review' => $data['review'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih atas penilaian Anda!');
    }

    private function sendEmail(?User $user, string $subject, string $headline, array $lines = []): void
    {
        if (! $user || ! $user->email) {
            return;
        }

        try {
            $user->notify(new ReportStatusNotification($subject, $headline, $lines, 'Buka Dashboard', route('dashboard')));
        } catch (Throwable $e) {
            Log::warning('Gagal mengirim email notifikasi: ' . $e->getMessage());
        }
    }
}
