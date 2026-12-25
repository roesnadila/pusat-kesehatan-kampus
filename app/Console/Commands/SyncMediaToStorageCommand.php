<?php

namespace App\Console\Commands;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HeroSlide;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SyncMediaToStorageCommand extends Command
{
    protected $signature = 'media:sync-storage {--disk=s3 : Target filesystem disk (default: s3 / Supabase Storage)}';

    protected $description = 'Unggah gambar seed lokal (public/images/) ke disk Storage produksi (Supabase Storage) dan perbarui path database.';

    public function handle(): int
    {
        $diskName = (string) $this->option('disk');
        $disk = Storage::disk($diskName);

        $models = [
            HealthArticle::class => 'articles',
            Facility::class => 'facilities',
            Announcement::class => 'announcements',
            HeroSlide::class => 'hero-slides',
        ];

        $uploaded = 0;

        foreach ($models as $modelClass => $folder) {
            $records = $modelClass::query()->whereNotNull('image')->get();

            foreach ($records as $record) {
                $path = ltrim((string) $record->image, '/');

                if (! Str::startsWith($path, 'images/')) {
                    continue;
                }

                $localFile = public_path($path);
                if (! file_exists($localFile)) {
                    $this->warn("File lokal tidak ditemukan: {$localFile}");

                    continue;
                }

                $targetPath = 'seed/'.basename($path);

                if (! $disk->exists($targetPath)) {
                    $stream = fopen($localFile, 'r');
                    $disk->put($targetPath, $stream, ['visibility' => 'public']);
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                    $uploaded++;
                    $this->line("Uploaded: {$targetPath}");
                }

                $record->image = $targetPath;
                $record->save();
            }
        }

        $this->info("Sinkronisasi selesai. {$uploaded} file baru diunggah ke disk '{$diskName}'.");

        return self::SUCCESS;
    }
}
