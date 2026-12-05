<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    /**
     * Unduh rekap laporan sebagai CSV (bisa dibuka langsung di Excel).
     */
    public function csv(Request $request): StreamedResponse
    {
        [$query] = $this->filteredQuery($request);

        $filename = 'laporan-sigap-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');

            // BOM supaya Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'No. Aduan', 'Tanggal', 'Judul', 'Kategori', 'Pelapor', 'Lokasi',
                'Status', 'Petugas', 'Eksekutor', 'Rating', 'Ulasan',
            ], ';', '"', '\\');

            $query->chunk(200, function ($reports) use ($out) {
                foreach ($reports as $report) {
                    fputcsv($out, [
                        $report->report_code,
                        $report->created_at->format('d/m/Y H:i'),
                        $this->safe($report->title),
                        $this->safe($report->category?->name),
                        $this->safe($report->user?->name),
                        $this->safe($report->location),
                        $report->status_label,
                        $this->safe($report->petugas?->name),
                        $this->safe($report->executor_name),
                        $report->rating ?? '',
                        $this->safe($report->review),
                    ], ';', '"', '\\');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Halaman rekap siap cetak. Dari browser: Cetak > Simpan sebagai PDF.
     */
    public function print(Request $request): View
    {
        [$query, $filters] = $this->filteredQuery($request);

        $reports = $query->get();

        $summary = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', Report::STATUS_PENDING)->count(),
            'processing' => $reports->whereIn('status', [Report::STATUS_VALIDATED, Report::STATUS_IN_PROGRESS])->count(),
            'completed' => $reports->where('status', Report::STATUS_COMPLETED)->count(),
            'rejected' => $reports->where('status', Report::STATUS_REJECTED)->count(),
            'avg_rating' => round((float) $reports->whereNotNull('rating')->avg('rating'), 1),
        ];

        return view('admin.report-print', compact('reports', 'summary', 'filters'));
    }

    /**
     * Halaman cetak detail khusus untuk 1 laporan terpilih.
     */
    public function printSingle(Report $report): View
    {
        $report->load(['user', 'category', 'petugas']);

        return view('admin.report-print-single', compact('report'));
    }

    /**
     * @return array{0: \Illuminate\Database\Eloquent\Builder, 1: array}
     */
    private function filteredQuery(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', Rule::in([
                Report::STATUS_PENDING,
                Report::STATUS_VALIDATED,
                Report::STATUS_IN_PROGRESS,
                Report::STATUS_COMPLETED,
                Report::STATUS_REJECTED,
            ])],
        ]);

        $query = Report::with(['user:id,name', 'category:id,name', 'petugas:id,name'])
            ->orderBy('id');

        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return [$query, $filters];
    }

    /**
     * Cegah CSV injection: sel yang diawali = + - @ dianggap rumus oleh Excel.
     */
    private function safe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}