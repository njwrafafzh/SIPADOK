<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SecureDocumentFiles extends Command
{
    protected $signature = 'documents:secure-files {--dry-run : Hanya tampilkan file yang akan dipindahkan}';
    protected $description = 'Pindahkan file dokumen lama dari disk publik ke penyimpanan privat';

    public function handle(): int
    {
        $documents = Document::where(function ($query) {
            $query->whereNull('file_disk')->orWhere('file_disk', 'public');
        })->whereNotNull('file_path')->get();
        $count = 0;
        foreach ($documents as $document) {
            $from = $document->file_disk ?: 'public';
            if (!Storage::disk($from)->exists($document->file_path)) {
                $this->warn("Lewati dokumen {$document->id}: file tidak ditemukan pada disk {$from}.");
                continue;
            }
            if ($this->option('dry-run')) {
                $this->line("Akan memindahkan dokumen {$document->id}: {$document->file_path}");
                $count++;
                continue;
            }
            if ($from !== 'local' && !Storage::disk('local')->exists($document->file_path)) {
                $stream = Storage::disk($from)->readStream($document->file_path);
                if ($stream === false) {
                    $this->error("Gagal membaca file dokumen {$document->id}; file sumber dipertahankan.");
                    continue;
                }
                try {
                    Storage::disk('local')->writeStream($document->file_path, $stream);
                } finally {
                    if (is_resource($stream)) fclose($stream);
                }
            }
            if (!Storage::disk('local')->exists($document->file_path)) {
                $this->error("Gagal menyalin file dokumen {$document->id}; file sumber dipertahankan.");
                continue;
            }
            $document->update(['file_disk' => 'local']);
            if ($from !== 'local') Storage::disk($from)->delete($document->file_path);
            $count++;
        }
        $this->info(($this->option('dry-run') ? 'Rencana: ' : 'Selesai: ').$count.' file diproses.');
        return self::SUCCESS;
    }
}
