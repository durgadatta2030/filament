<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeToServiceNotification extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to '.config('app.name'))
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('Thank you for signing up for our service.')
            ->line('This message confirms that email notifications are working.')
            ->action('Visit '.config('app.name'), url('/'))
            ->line('We are glad to have you with us.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array{title: string, message: string}
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Welcome to '.config('app.name'),
            'message' => 'Thank you for signing up for our service, '.$notifiable->name.'.',
        ];
    }
}
