<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function index(): View
    {
        $petugasList = User::with('category')
            ->where('role', User::ROLE_PETUGAS)
            ->withCount([
                'handledReports as active_count' => fn ($q) => $q->where('status', Report::STATUS_IN_PROGRESS),
                'handledReports as done_count' => fn ($q) => $q->where('status', Report::STATUS_COMPLETED),
            ])
            ->orderByDesc('is_active')
            ->orderBy('active_count')
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $activePetugasByCategory = User::query()
            ->with('category:id,name')
            ->where('role', User::ROLE_PETUGAS)
            ->where('is_active', true)
            ->whereNotNull('category_id')
            ->withCount([
                'handledReports as active_count' => fn ($q) => $q->where('status', Report::STATUS_IN_PROGRESS),
            ])
            ->orderBy('active_count')
            ->orderBy('name')
            ->get()
            ->groupBy('category_id');

        $queuedReports = Report::with(['category:id,name', 'user:id,name'])
            ->where('status', Report::STATUS_VALIDATED)
            ->whereNull('petugas_id')
            ->oldest()
            ->get();

        // Kategori dianggap "kritis/hampir penuh" jika >= 80% petugas aktif sedang kerja (atau 0 petugas aktif).
        // Contoh: 5 petugas -> >= 4 sibuk memicu; turun jadi <= 3 sibuk (free >= 2) -> hilang otomatis.
        $criticalCategoryIds = [];
        $categoryLoadSummary = collect();

        foreach ($activePetugasByCategory as $categoryId => $members) {
            $total = $members->count();
            $busy = $members->filter(fn ($p) => (int) ($p->active_count ?? 0) >= 1)->count();
            $free = $total - $busy;
            $requiredBusy = $total <= 2 ? $total : (int) ceil($total * 0.8);
            $isCritical = $total === 0 || $busy >= $requiredBusy;

            if ($isCritical) {
                $criticalCategoryIds[] = (int) $categoryId;
            }

            $categoryLoadSummary->push([
                'category_id' => (int) $categoryId,
                'category_name' => $members->first()?->category?->name ?? 'Tanpa kategori',
                'total' => $total,
                'busy' => $busy,
                'free' => $free,
                'required_busy' => $requiredBusy,
                'is_critical' => $isCritical,
            ]);
        }

        $categoryLoadSummary = $categoryLoadSummary->sortBy('category_name')->values();

        return view('admin.petugas.index', compact(
            'petugasList',
            'queuedReports',
            'activePetugasByCategory',
            'criticalCategoryIds',
            'categoryLoadSummary'
        ));
    }

    public function create(Request $request): View
    {
        $selectedCategoryId = $request->integer('category_id') ?: null;

        return view('admin.petugas.form', [
            'petugas' => null,
            'categories' => Category::orderBy('name')->get(),
            'selectedCategoryId' => $selectedCategoryId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'login_token' => ['required', 'string', 'max:255', 'unique:users,login_token'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $petugas = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'login_token' => $data['login_token'] ?? null,
            'category_id' => $data['category_id'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_PETUGAS,
            'is_active' => true,
        ]);

        app(AuditLogger::class)->log(
            'petugas.created',
            'petugas',
            $petugas->id,
            'Petugas baru dibuat.',
            null,
            ['name' => $petugas->name, 'email' => $petugas->email, 'category_id' => $petugas->category_id]
        );

        return redirect()->route('admin.petugas.index')
            ->with('success', 'Akun petugas "' . $data['name'] . '" berhasil dibuat.');
    }

    public function edit(User $petugas): View
    {
        $this->ensurePetugas($petugas);

        return view('admin.petugas.form', [
            'petugas' => $petugas,
            'categories' => Category::orderBy('name')->get(),
            'selectedCategoryId' => $petugas->category_id,
        ]);
    }

    public function update(Request $request, User $petugas): RedirectResponse
    {
        $this->ensurePetugas($petugas);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($petugas->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'login_token' => ['required', 'string', 'max:255', Rule::unique('users', 'login_token')->ignore($petugas->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $oldValues = [
            'name' => $petugas->name,
            'email' => $petugas->email,
            'phone' => $petugas->phone,
            'login_token' => $petugas->login_token,
            'category_id' => $petugas->category_id,
        ];

        $released = 0;

        DB::transaction(function () use ($petugas, $data, &$released, &$oldValues) {
            if ((int) $data['category_id'] !== (int) $petugas->category_id) {
                $released = $this->releaseHeldReports($petugas);
            }

            $petugas->fill([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'login_token' => $data['login_token'] ?? null,
                'category_id' => $data['category_id'],
            ]);

            if (! empty($data['password'])) {
                $oldValues['password'] = 'diubah';
                $petugas->password = Hash::make($data['password']);
            }

            $petugas->save();
        });

        $newValues = [
            'name' => $petugas->name,
            'email' => $petugas->email,
            'phone' => $petugas->phone,
            'login_token' => $petugas->login_token,
            'category_id' => $petugas->category_id,
        ];

        if (! empty($data['password'])) {
            $newValues['password'] = 'diubah';
        }

        $changed = array_filter($newValues, fn ($value, $key) => isset($oldValues[$key]) && $oldValues[$key] !== $value, ARRAY_FILTER_USE_BOTH);

        app(AuditLogger::class)->log(
            'petugas.updated',
            'petugas',
            $petugas->id,
            'Data petugas diperbarui.',
            array_intersect_key($oldValues, $changed),
            $changed
        );

        $message = 'Data petugas "' . $petugas->name . '" diperbarui.';
        if ($released > 0) {
            $message .= ' ' . $released . ' laporan yang dipegang dikembalikan ke antrean.';
        }

        return redirect()->route('admin.petugas.index')->with('success', $message);
    }

    public function toggle(User $petugas): RedirectResponse
    {
        $this->ensurePetugas($petugas);

        if (! $petugas->is_active) {
            $released = 0;
            $petugas->update(['is_active' => true]);

            app(AuditLogger::class)->log(
                'petugas.activated',
                'petugas',
                $petugas->id,
                'Petugas diaktifkan kembali.',
                ['is_active' => false],
                ['is_active' => true, 'released_reports' => $released]
            );

            return back()->with('success', 'Akun "' . $petugas->name . '" diaktifkan kembali.');
        }

        $released = 0;

        DB::transaction(function () use ($petugas, &$released) {
            $released = $this->releaseHeldReports($petugas);
            $petugas->update(['is_active' => false]);
        });

        app(AuditLogger::class)->log(
            'petugas.deactivated',
            'petugas',
            $petugas->id,
            'Petugas dinonaktifkan dan laporan dikembalikan ke antrean.',
            ['is_active' => true],
            ['is_active' => false, 'released_reports' => $released]
        );

        $message = 'Akun "' . $petugas->name . '" dinonaktifkan.';
        if ($released > 0) {
            $message .= ' ' . $released . ' laporan yang dipegang dikembalikan ke antrean.';
        }

        $remaining = User::where('role', User::ROLE_PETUGAS)
            ->where('category_id', $petugas->category_id)
            ->where('is_active', true)
            ->count();

        if ($remaining === 0) {
            return back()->with('error', $message . ' Peringatan: kategori ini tidak lagi memiliki petugas aktif.');
        }

        return back()->with('success', $message);
    }

    private function releaseHeldReports(User $petugas): int
    {
        return Report::where('petugas_id', $petugas->id)
            ->where('status', Report::STATUS_IN_PROGRESS)
            ->update([
                'status' => Report::STATUS_VALIDATED,
                'petugas_id' => null,
            ]);
    }

    private function ensurePetugas(User $user): void
    {
        abort_unless($user->role === User::ROLE_PETUGAS, 404);
    }
}
