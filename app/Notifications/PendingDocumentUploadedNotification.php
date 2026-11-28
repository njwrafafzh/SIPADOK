<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PendingDocumentUploadedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private int $documentId,
        private string $documentTitle,
        private string $uploaderName,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Dokumen baru menunggu verifikasi',
            'message' => $this->uploaderName.' mengunggah dokumen "'.$this->documentTitle.'". Silakan periksa di Manajemen & Verifikasi.',
            'document_id' => $this->documentId,
            'target' => 'documents.show',
        ];
    }
}
