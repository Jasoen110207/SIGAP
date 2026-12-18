<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class WargaModerationController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_USER)
            ->withCount([
                'reports',
                'reports as rejected_count' => fn ($q) => $q->where('status', Report::STATUS_REJECTED),
            ]);

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        } elseif ($request->input('status') === 'active') {
            $query->where('is_active', true);
        }

        $wargaList = $query->orderBy('is_active')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.warga.index', compact('wargaList'));
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === User::ROLE_USER, 404);

        $data = $request->validate([
            'suspended_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasReasonColumn = Schema::hasColumn('users', 'suspended_reason');

        if (! $user->is_active) {
            $oldReason = $hasReasonColumn ? $user->suspended_reason : null;
            $payload = ['is_active' => true];
            if ($hasReasonColumn) {
                $payload['suspended_reason'] = null;
            }

            $user->update($payload);

            app(AuditLogger::class)->log(
                'user.reactivated',
                'user',
                $user->id,
                'Akun warga diaktifkan kembali oleh admin.',
                ['is_active' => false, 'suspended_reason' => $oldReason],
                ['is_active' => true, 'suspended_reason' => null]
            );

            return back()->with('success', 'Akun warga "' . $user->name . '" diaktifkan kembali.');
        }

        $reason = trim((string) ($data['suspended_reason'] ?? ''));
        if ($reason === '') {
            $reason = 'Dinonaktifkan oleh admin karena indikasi pelanggaran / laporan tidak valid.';
        }

        $payload = ['is_active' => false];
        if ($hasReasonColumn) {
            $payload['suspended_reason'] = $reason;
        }

        $user->update($payload);

        app(AuditLogger::class)->log(
            'user.deactivated',
            'user',
            $user->id,
            'Akun warga dinonaktifkan oleh admin.',
            ['is_active' => true],
            ['is_active' => false, 'suspended_reason' => $reason]
        );

        return back()->with('success', 'Akun warga "' . $user->name . '" berhasil dinonaktifkan.');
    }
}
