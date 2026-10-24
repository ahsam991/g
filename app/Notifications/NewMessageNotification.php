<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Message $message, public string $url) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New message from '.$this->senderName())
            ->greeting('Hello '.Str::before($notifiable->name, ' ').',')
            ->line($this->senderName().' wrote:')
            ->line(Str::limit($this->message->body, 300))
            ->action('Open the conversation', $this->url);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New message from '.$this->senderName(),
            'body' => Str::limit($this->message->body, 120),
            'url' => $this->url,
        ];
    }

    private function senderName(): string
    {
        return $this->message->sender?->name ?? 'Global Consultancy';
    }
}
