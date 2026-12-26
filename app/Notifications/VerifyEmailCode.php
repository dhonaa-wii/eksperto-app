<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerifyEmailCode extends Notification
{
    public function __construct(public readonly string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Verify your EKSPERTO email address')
            ->line("Your verification code is {$this->code}.")
            ->line('Enter this code within 10 minutes to verify your email address.')
            ->action('Verify my account', route('verification.notice'));
    }
}
