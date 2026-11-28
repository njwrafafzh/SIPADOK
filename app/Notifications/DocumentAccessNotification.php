<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DocumentAccessNotification extends Notification
{
    use Queueable;

    public function __construct(private string $title, private string $message, private int $documentId, private string $target = 'documents.show') {}

    public function via(object $notifiable): array { return ['database']; }

    public function toDatabase(object $notifiable): array
    {
        return ['title' => $this->title, 'message' => $this->message, 'document_id' => $this->documentId, 'target' => $this->target];
    }
}
