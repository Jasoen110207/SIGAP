<?php

namespace App\Http\Controllers;

use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function storageDisk(): string
    {
        return config('filesystems.default', 's3');
    }

    private function normalizePhotoPath(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return preg_replace('#^/?(storage|public)/#', '', ltrim($path, '/'));
    }

    /**
     * Ubah data diri (nama, nomor HP, alamat). Email tidak bisa diubah
     * karena dipakai sebagai identitas login.
     */
    public function updateData(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'phone.required'   => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
        ]);

        $user = $request->user();
        $old  = $user->only(['name', 'phone', 'address']);

        $user->fill($data)->save();

        app(AuditLogger::class)->log(
            'profile.updated',
            'user',
            $user->id,
            'Data profil diperbarui oleh pengguna.',
            $old,
            $data
        );

        return back()->with('success', 'Data profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user     = $request->user();
        $oldPhoto = $this->normalizePhotoPath($user->photo);
        $diskName = $this->storageDisk();
        $path     = $request->file('photo')->store('profile-photos', $diskName);

        if ($oldPhoto && Storage::disk($diskName)->exists($oldPhoto)) {
            Storage::disk($diskName)->delete($oldPhoto);
        }

        $user->photo = $path;
        $user->save();

        app(AuditLogger::class)->log(
            'profile.photo_updated',
            'user',
            $user->id,
            'Foto profil diperbarui oleh pengguna.',
            ['photo' => $oldPhoto],
            ['photo' => $path]
        );

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user     = $request->user();
        $oldPhoto = $this->normalizePhotoPath($user->photo);
        $diskName = $this->storageDisk();

        if ($oldPhoto) {
            if (Storage::disk($diskName)->exists($oldPhoto)) {
                Storage::disk($diskName)->delete($oldPhoto);
            }

            $user->photo = null;
            $user->save();

            app(AuditLogger::class)->log(
                'profile.photo_deleted',
                'user',
                $user->id,
                'Foto profil dihapus oleh pengguna.',
                ['photo' => $oldPhoto],
                ['photo' => null]
            );
        }

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }
}
