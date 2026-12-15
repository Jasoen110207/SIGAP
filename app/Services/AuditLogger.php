<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class AuditLogger
{
    private static ?bool $chainReady = null;

    // Nilai kolom ini tidak pernah disimpan apa adanya di log (data pribadi / rahasia).
    private const MASKED_KEYS = ['phone', 'address', 'login_token'];

    public function log(string $action, ?string $subjectType = null, ?int $subjectId = null, string $description = '', ?array $old = null, ?array $new = null): void
    {
        try {
            $request = request();
            $user = Auth::user();

            $payload = [
                'user_id' => $user?->id,
                'user_name' => $user?->name,
                'user_role' => $user?->role,
                'user_email' => $user?->email,
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'description' => $description ?: $this->defaultDescription($action),
                'old_values' => $this->sanitize($old),
                'new_values' => $this->sanitize($new),
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->header('User-Agent'),
                'created_at' => now(),
            ];

            if ($this->chainReady()) {
                $this->writeChained($payload);
            } else {
                AuditLog::create($payload);
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat audit log: ' . $e->getMessage(), [
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
            ]);
            report($e);
        }
    }

    /**
     * Tulis catatan dengan hash yang menyambung ke catatan sebelumnya.
     */
    private function writeChained(array $payload): void
    {
        DB::transaction(function () use ($payload) {
            $log = new AuditLog($payload);

            $last = AuditLog::query()->orderByDesc('id')->first(['id', 'hash']);
            $prev = ($last && $last->hash) ? $last->hash : AuditLog::GENESIS_HASH;

            $log->prev_hash = $prev;
            $log->hash = AuditLog::computeHash($log->getAttributes(), $prev);
            $log->save();
        });
    }

    /**
     * Kalau migration hash chain belum dijalankan, tetap catat seperti biasa.
     */
    private function chainReady(): bool
    {
        if (self::$chainReady === null) {
            self::$chainReady = Schema::hasColumn('audit_logs', 'hash')
                && Schema::hasColumn('audit_logs', 'prev_hash');
        }

        return self::$chainReady;
    }

    private function defaultDescription(string $action): string
    {
        return match ($action) {
            'auth.login' => 'Login berhasil.',
            'auth.login_failed' => 'Login gagal.',
            'auth.logout' => 'Logout berhasil.',
            'auth.register' => 'Registrasi akun baru.',
            'auth.blocked_inactive' => 'Akun dinonaktifkan saat sesi aktif.',
            default => 'Aksi dicatat.'
        };
    }

    private function sanitize(?array $values): ?array
    {
        if ($values === null || $values === []) {
            return $values;
        }

        $sanitized = [];

        foreach ($values as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (in_array($normalizedKey, ['password', 'password_confirmation', '_token', 'remember_token'], true)) {
                continue;
            }

            if (in_array($normalizedKey, self::MASKED_KEYS, true)) {
                $sanitized[$key] = ($value === null || $value === '') ? $value : '[disamarkan]';
                continue;
            }

            $sanitized[$key] = $this->normalizeValue($value);
        }

        return $sanitized === [] ? null : $sanitized;
    }

    private function normalizeValue(mixed $value): mixed
    {
        if (is_array($value)) {
            $result = [];
            foreach ($value as $key => $item) {
                $normalizedKey = strtolower((string) $key);

                if (in_array($normalizedKey, ['password', 'password_confirmation', '_token', 'remember_token'], true)) {
                    continue;
                }

                if (in_array($normalizedKey, self::MASKED_KEYS, true)) {
                    $result[$key] = ($item === null || $item === '') ? $item : '[disamarkan]';
                    continue;
                }

                $result[$key] = $this->normalizeValue($item);
            }

            return $result;
        }

        if (is_string($value) && strlen($value) > 150) {
            return substr($value, 0, 150);
        }

        return $value;
    }
}