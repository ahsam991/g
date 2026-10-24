<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent when an appointment is booked, cancelled, or is 24 hours away. Booking emails carry an .ics calendar file. */
class AppointmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public const BOOKED = 'booked';

    public const CANCELLED = 'cancelled';

    public const REMINDER = 'reminder';

    public function __construct(public Appointment $appointment, public string $event, public string $url) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->title())
            ->line($this->summary())
            ->action('View appointment', $this->url);

        if ($this->event !== self::CANCELLED) {
            $mail->attachData($this->ics(), 'appointment.ics', ['mime' => 'text/calendar']);
        }

        return $mail;
    }

    public function toArray(object $notifiable): array
    {
        return ['title' => $this->title(), 'body' => $this->summary(), 'url' => $this->url];
    }

    private function title(): string
    {
        return match ($this->event) {
            self::BOOKED => 'Appointment booked',
            self::CANCELLED => 'Appointment cancelled',
            default => 'Reminder: appointment tomorrow',
        };
    }

    private function summary(): string
    {
        $local = $this->appointment->starts_at->copy()->setTimezone(config('app.display_timezone'));

        return sprintf(
            '%s with %s, %s (UK time), %s.',
            $this->event === self::CANCELLED ? 'Cancelled' : 'Appointment',
            $this->appointment->consultant->name,
            $local->format('l j F Y, H:i'),
            strtolower(Appointment::MODES[$this->appointment->mode] ?? $this->appointment->mode),
        );
    }

    private function ics(): string
    {
        $fmt = fn ($dt) => $dt->copy()->setTimezone('UTC')->format('Ymd\THis\Z');

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Global Consultancy Education//CRM//EN',
            'BEGIN:VEVENT',
            'UID:appointment-'.$this->appointment->id.'@gconsultancy.co.uk',
            'DTSTAMP:'.$fmt(now()),
            'DTSTART:'.$fmt($this->appointment->starts_at),
            'DTEND:'.$fmt($this->appointment->ends_at),
            'SUMMARY:Appointment with '.$this->appointment->consultant->name,
            'END:VEVENT',
            'END:VCALENDAR',
        ])."\r\n";
    }
}
