<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReportStatusNotification extends Notification
{
    /**
     * @param  string[]  $lines  Baris keterangan tambahan di badan email.
     */
    public function __construct(
        public string $subjectLine,
        public string $headline,
        public array $lines = [],
        public ?string $actionText = null,
        public ?string $actionUrl = null,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->subjectLine)
            ->greeting('Halo, ' . ($notifiable->name ?? 'Warga') . '!')
            ->line($this->headline);

        foreach ($this->lines as $line) {
            $mail->line($line);
        }

        if ($this->actionText && $this->actionUrl) {
            $mail->action($this->actionText, $this->actionUrl);
        }

        return $mail->salutation('Salam, Tim SIGAP');
    }
}