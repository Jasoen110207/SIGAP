<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class AuditLog extends Model
{
    public const GENESIS_HASH = '0000000000000000000000000000000000000000000000000000000000000000';

    // Kolom yang ikut dihitung dalam hash tiap catatan.
    private const HASH_FIELDS = [
        'created_at', 'user_id', 'user_name', 'user_role', 'user_email',
        'action', 'subject_type', 'subject_id', 'description',
        'old_values', 'new_values', 'ip_address', 'user_agent',
    ];

    public $timestamps = false;

    protected $attributes = [
        'user_id' => null,
        'user_name' => null,
        'user_role' => null,
        'user_email' => null,
        'action' => null,
        'subject_type' => null,
        'subject_id' => null,
        'description' => '',
        'old_values' => null,
        'new_values' => null,
        'ip_address' => null,
        'user_agent' => null,
    ];

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'user_email',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public static function actionLabel(string $action): string
    {
        return match ($action) {
            'auth.login' => 'Login berhasil',
            'auth.login_failed' => 'Login gagal',
            'auth.login_blocked' => 'Login diblokir sementara',
            'auth.logout' => 'Logout',
            'auth.register' => 'Registrasi warga',
            'auth.blocked_inactive' => 'Akun dinonaktifkan',
            'auth.password_changed' => 'Password diubah',
            'auth.password_reset' => 'Password direset',
            'profile.updated' => 'Profil diperbarui',
            'backup.created' => 'Backup dibuat',
            'backup.auto_created' => 'Backup otomatis dibuat',
            'backup.downloaded' => 'Backup diunduh',
            'backup.deleted' => 'Backup dihapus',
            'report.created' => 'Laporan dibuat',
            'report.validated' => 'Laporan disetujui',
            'report.rejected' => 'Laporan ditolak',
            'report.claimed' => 'Laporan diambil petugas',
            'report.released' => 'Laporan dikembalikan ke antrean',
            'report.completed' => 'Laporan selesai',
            'report.rated' => 'Penilaian laporan',
            'petugas.created' => 'Petugas dibuat',
            'petugas.updated' => 'Petugas diperbarui',
            'petugas.deactivated' => 'Petugas dinonaktifkan',
            'petugas.activated' => 'Petugas diaktifkan',
            default => ucfirst(str_replace(['.', '_'], ' ', $action)),
        };
    }

    /**
     * Hash SHA-256 sebuah catatan, digabung dengan hash catatan sebelumnya.
     * Mengubah isi catatan lama, atau menghapusnya, akan memutus rantai ini.
     *
     * @param array<string, mixed> $attributes atribut mentah (seperti tersimpan di database)
     */
    public static function computeHash(array $attributes, string $prevHash): string
    {
        $data = [];

        foreach (self::HASH_FIELDS as $field) {
            $value = $attributes[$field] ?? null;

            if (in_array($field, ['old_values', 'new_values'], true)) {
                $data[$field] = self::canonicalJson($value);
                continue;
            }

            $data[$field] = $value === null ? null : (string) $value;
        }

        return hash(
            'sha256',
            $prevHash . '|' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    /**
     * Periksa seluruh rantai hash.
     *
     * @return array{ok: bool, checked: int, legacy: int, head: ?string, broken_at: ?int, reason: ?string}
     */
    public static function verifyChain(): array
    {
        $legacy = self::query()->whereNull('hash')->count();
        $prev = self::GENESIS_HASH;
        $checked = 0;

        foreach (self::query()->whereNotNull('hash')->orderBy('id')->cursor() as $log) {
            $raw = $log->getAttributes();

            if (($raw['prev_hash'] ?? null) !== $prev) {
                return [
                    'ok' => false, 'checked' => $checked, 'legacy' => $legacy, 'head' => $prev,
                    'broken_at' => (int) $log->id,
                    'reason' => 'Rantai terputus: ada catatan sebelumnya yang dihapus atau urutannya diubah.',
                ];
            }

            $expected = self::computeHash($raw, $prev);

            if (! hash_equals($expected, (string) ($raw['hash'] ?? ''))) {
                return [
                    'ok' => false, 'checked' => $checked, 'legacy' => $legacy, 'head' => $prev,
                    'broken_at' => (int) $log->id,
                    'reason' => 'Isi catatan berubah: hash tidak cocok.',
                ];
            }

            $prev = (string) $raw['hash'];
            $checked++;
        }

        return [
            'ok' => true, 'checked' => $checked, 'legacy' => $legacy,
            'head' => $checked > 0 ? $prev : null,
            'broken_at' => null, 'reason' => null,
        ];
    }

    private static function canonicalJson(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $decoded = json_decode((string) $value, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return (string) $value;
        }

        $decoded = self::sortKeys($decoded);

        return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function sortKeys(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        foreach ($value as $k => $v) {
            $value[$k] = self::sortKeys($v);
        }

        ksort($value);

        return $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDisplayObjectAttribute(): string
    {
        $subjectType = data_get($this, 'subject_type');
        $subjectId = data_get($this, 'subject_id');

        if (! $subjectType || $subjectId === null) {
            return '—';
        }

        return match ($subjectType) {
            'report' => 'Laporan #' . $subjectId,
            'user' => 'Akun #' . $subjectId,
            'petugas' => 'Petugas #' . $subjectId,
            default => ucfirst($subjectType) . ' #' . $subjectId,
        };
    }

    public function getActorLabelAttribute(): string
    {
        $userName = trim((string) data_get($this, 'user_name', ''));
        $userRole = (string) data_get($this, 'user_role', 'tanpa peran');

        if ($userName !== '') {
            return trim($userName . ' (' . $userRole . ')');
        }

        return 'Sistem';
    }

    public function getCreatedAtLabelAttribute(): string
    {
        $createdAt = data_get($this, 'created_at');

        return $createdAt
            ? $createdAt->locale('id')->translatedFormat('d F Y, H:i:s')
            : '—';
    }

    protected static function booted(): void
    {
        static::updating(function (self $model) {
            throw new LogicException('Audit log tidak dapat diubah.');
        });

        static::deleting(function (self $model) {
            throw new LogicException('Audit log tidak dapat dihapus.');
        });
    }
}