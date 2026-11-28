<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ExpiredDocumentDeletedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private string $documentTitle,
        private string $expirationDate,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Dokumen kedaluwarsa dihapus',
            'message' => 'Dokumen "'.$this->documentTitle.'" telah kedaluwarsa pada '.$this->expirationDate.' dan dihapus otomatis dari arsip.',
            'target' => 'activity_logs.index',
        ];
    }
}
