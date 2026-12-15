<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class EncryptUserData extends Command
{
    protected $signature = 'sigap:encrypt-data {--dry-run : Hanya hitung, tanpa mengubah data}';

    protected $description = 'Enkripsi nomor HP dan alamat pengguna yang masih tersimpan sebagai teks biasa';

    private const FIELDS = ['phone', 'address'];

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $converted = 0;
        $already = 0;

        $rows = DB::table('users')->select(['id', ...self::FIELDS])->orderBy('id')->get();

        foreach ($rows as $row) {
            $updates = [];

            foreach (self::FIELDS as $field) {
                $value = $row->{$field};

                if ($value === null || $value === '') {
                    continue;
                }

                try {
                    Crypt::decryptString($value);
                    $already++;
                } catch (DecryptException) {
                    $updates[$field] = Crypt::encryptString((string) $value);
                    $converted++;
                }
            }

            if ($updates && ! $dry) {
                DB::table('users')->where('id', $row->id)->update($updates);
            }
        }

        $this->line('Sudah terenkripsi : ' . $already);
        $this->line(($dry ? 'Akan dienkripsi   : ' : 'Berhasil dienkripsi: ') . $converted);

        if ($dry) {
            $this->warn('Mode dry-run: tidak ada data yang diubah.');
        } else {
            $this->info('Selesai. Pastikan APP_KEY di .env dicadangkan terpisah.');
        }

        return self::SUCCESS;
    }
}