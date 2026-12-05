<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function sendMessage(?string $target, string $message): bool
    {
        $phone = self::normalizePhone($target);
        $token = config('services.whatsapp.token');
        $url = config('services.whatsapp.url', 'https://api.fonnte.com/send');

        if (blank($phone) || blank($token) || blank($url)) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->withoutVerifying()
                ->timeout(8)
                ->asForm()
                ->post($url, [
                    'target' => $phone,
                    'message' => $message,
                ]);

            $result = $response->json();

            if ($response->failed() || !($result['status'] ?? false)) {
                Log::warning('WhatsApp gagal dikirim.', [
                    'target' => $phone,
                    'status' => $response->status(),
                    'response' => $result,
                ]);

                return false;
            }

            Log::info('WhatsApp berhasil dikirim.', [
                'target' => $phone,
                'response' => $result,
            ]);

            return true;

        } catch (\Throwable $e) {
            Log::warning('WhatsApp gateway exception.', [
                'target' => $phone,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Membuat pesan notifikasi laporan beserta estimasi ML.
     */
    public static function sendReportUpdate(
        ?string $target,
        Report $report
    ): bool {
        $statusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'validated' => 'Terverifikasi / Menunggu Petugas',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];

        $status = $statusLabels[$report->status] ?? 'Tidak Diketahui';

        $message = "SIGAP - INFORMASI LAPORAN\n\n";

        $message .= "Nomor Laporan: #{$report->id}\n";
        $message .= "Judul: {$report->title}\n";
        $message .= "Status: {$status}\n";

        if ($report->eta_estimated_completion_at) {
            $estimatedDate = $report->eta_estimated_completion_at
                ->timezone(config('app.timezone', 'Asia/Jakarta'))
                ->format('d-m-Y H:i');

            $message .= "\nESTIMASI PENYELESAIAN\n";
            $message .= "Perkiraan selesai: {$estimatedDate} WIB\n";
            $message .= "\nCatatan: Estimasi ini merupakan simulasi Machine Learning dan belum divalidasi menggunakan data historis SIGAP. Waktu sebenarnya dapat berbeda.\n";
        }

        $message .= "\nTerima kasih telah menggunakan layanan SIGAP.";

        return self::sendMessage($target, $message);
    }

    protected static function normalizePhone(?string $target): ?string
    {
        if (blank($target)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $target);

        if (blank($digits)) {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }
}
