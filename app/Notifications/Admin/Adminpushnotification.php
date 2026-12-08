<?php

namespace App\Notifications\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Kutia\Larafirebase\Facades\Larafirebase;

class Adminpushnotification extends Notification
{
    use Queueable;

    public $adminpushnotification;

    /**
     * Create a new notification instance.
     */
    public function __construct($adminpushnotification)
    {
        $this->adminpushnotification = $adminpushnotification;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['firebase'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toFirebase(object $notifiable): void
    {

        if ($notifiable->device_token) {
            Larafirebase::withTitle($this->adminpushnotification['title'])
                ->withBody($this->adminpushnotification['body'])
            // ->withImage('https://firebase.google.com/images/social.png')
                ->withIcon('https://seeklogo.com/images/F/firebase-logo-402F407EE0-seeklogo.com.png')
                ->withSound('default')
            // ->withClickAction('https://www.google.com')
                ->withPriority('high')
                ->withAdditionalData([
                    'color' => '#FFA500',
                    'badge' => 0,
                ])
                ->sendNotification($notifiable->device_token);
        } else {
            Log::info("No Token Found");
        }

    }
}
