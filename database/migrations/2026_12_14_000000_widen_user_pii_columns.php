<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WidenUserPiiColumns extends Migration
{
    /**
     * Nomor HP dan alamat sekarang disimpan terenkripsi, hasilnya jauh lebih panjang
     * dari teks aslinya. Di MySQL kolom varchar(20) / varchar(255) akan menolaknya
     * ("Data too long"), jadi kolomnya dilebarkan menjadi TEXT.
     * SQLite tidak membatasi panjang varchar, jadi dilewati.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users') || DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->text('phone')->nullable()->change();
            $table->text('address')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Sengaja tidak dikembalikan: memperkecil kolom akan memotong data terenkripsi.
    }
}
