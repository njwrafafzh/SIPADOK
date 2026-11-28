<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\Document;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DeleteExpiredDocuments extends Command
{
    protected $signature = 'documents:delete-expired';

    protected $description =
        'Menghapus dokumen kedaluwarsa dari database dan penyimpanan file';

    public function handle(): int
    {
        // Dokumen permanen (expires_at NULL) tidak ikut dihapus.
        // Dokumen dihapus setelah tanggal kedaluwarsanya terlewati.
        $expiredDocuments = Document::whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $deletedCount = 0;

        foreach ($expiredDocuments as $document) {
            $documentId = $document->id;
            $title = $document->title;
            $filePath = $document->file_path;
            $fileDisk = $document->file_disk ?: 'public';

            try {
                DB::transaction(function () use (
                    $document,
                    $title,
                    $documentId,
                    &$deletedCount
                ) {
                    // Catat aktivitas sebelum menghapus record.
                    ActivityLog::create([
                        'user_id' => null,
                        'action' => 'delete_expired_document',
                        'description' =>
                            'Dokumen "' . $title .
                            '" dihapus otomatis karena kedaluwarsa.',
                        'reason' =>
                            'Tanggal kedaluwarsa: ' .
                            $document->expires_at->format('d/m/Y H:i') . '.',
                        'ip_address' => null,
                    ]);

                    $document->delete();

                    $deletedCount++;
                });

                // Hapus file PDF setelah record database berhasil dihapus.
                if ($filePath && Storage::disk($fileDisk)->exists($filePath)) {
                    $deleted = Storage::disk($fileDisk)->delete($filePath);

                    if (!$deleted) {
                        $this->error(
                            'Record dokumen ID ' . $documentId .
                            ' sudah dihapus, tetapi file gagal dihapus: ' .
                            $filePath
                        );
                    }
                }
            } catch (Throwable $e) {
                report($e);

                $this->error(
                    'Gagal menghapus dokumen ID ' . $documentId .
                    ': ' . $e->getMessage()
                );
            }
        }

        $this->info(
            'Selesai. ' . $deletedCount .
            ' dokumen kedaluwarsa telah dihapus dari database.'
        );

        return self::SUCCESS;
    }
}
