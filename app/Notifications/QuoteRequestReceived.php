<?php

namespace App\Notifications;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class QuoteRequestReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public QuoteRequest $quoteRequest) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $quote = $this->quoteRequest;

        $mail = (new MailMessage)
            ->subject('New quote request: '.$quote->service.' ('.$quote->country.')')
            ->greeting('New quote request received')
            ->line('**Name:** '.$quote->name)
            ->line('**WhatsApp:** '.$quote->whatsapp)
            ->line('**Country:** '.$quote->country.($quote->city ? ' / '.$quote->city : ''));

        if ($quote->email) {
            $mail->line('**Email:** '.$quote->email);
        }

        $mail->line('**Service:** '.$quote->service);

        if ($quote->project_location) {
            $mail->line('**Project location:** '.$quote->project_location);
        }

        if ($quote->preferred_stone) {
            $mail->line('**Preferred stone:** '.$quote->preferred_stone);
        }

        if ($quote->dimensions) {
            $mail->line('**Dimensions:** '.$quote->dimensions);
        }

        if ($quote->budget) {
            $mail->line('**Budget:** '.$quote->budget);
        }

        if ($quote->message) {
            $mail->line('**Message:** '.$quote->message);
        }

        if (! empty($quote->details)) {
            $mail->line('**Details:** '.json_encode($quote->details));
        }

        if (! empty($quote->attachments)) {
            $mail->line('**Attachments:** '.count($quote->attachments).' file(s). View them in the admin dashboard.');
        }

        return $mail;
    }
}
