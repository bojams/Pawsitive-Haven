<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ShelterInvitation extends Notification
{
    use Queueable;

    /**
     * @param  string  $roleLabel  Label peran yang diberikan administrator.
     */
    public function __construct(public readonly string $roleLabel) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Pawsitive Haven account is ready')
            ->line('An administrator has sent you an invitation to Pawsitive Haven.')
            ->line('Your role: '.$this->roleLabel)
            ->action('Sign in', URL::route('login'))
            ->line('If you were not expecting this invitation, you can ignore this email.');
    }
}
