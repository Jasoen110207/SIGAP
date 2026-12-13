<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class CheckRoutes extends Command
{
    protected $signature = 'sigap:route-check';

    protected $description = 'Cari nama route yang dipakai di view/controller tapi belum terdaftar di routes/web.php';

    public function handle(): int
    {
        $defined = array_keys(Route::getRoutes()->getRoutesByName());

        $used = [];

        foreach ([resource_path('views'), app_path()] as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            foreach (File::allFiles($dir) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }

                $content = file_get_contents($file->getPathname());

                if (preg_match_all('/(?<!\w)(?<!\$request->)(?<!request\(\)->)route\(\s*[\'"]([A-Za-z0-9_.\-]+)[\'"]/', $content, $matches)) {
                    foreach (array_unique($matches[1]) as $name) {
                        $used[$name][] = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    }
                }
            }
        }

        $missing = array_diff_key($used, array_flip($defined));

        if (! $missing) {
            $this->info('Semua nama route yang dipakai sudah terdaftar.');

            return self::SUCCESS;
        }

        ksort($missing);

        $this->error(count($missing) . ' nama route dipakai tapi BELUM terdaftar:');

        foreach ($missing as $name => $files) {
            $this->line('');
            $this->line("  {$name}");

            foreach (array_unique($files) as $file) {
                $this->line("      dipakai di: {$file}");
            }
        }

        return self::FAILURE;
    }
}