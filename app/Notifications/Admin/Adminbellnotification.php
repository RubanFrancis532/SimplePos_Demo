<?php

namespace App\Notifications\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class Adminbellnotification extends Notification
{
    use Queueable;

    public $adminnotification;
    /**
     * Create a new notification instance.
     */
    public function __construct($data)
    {
        $this->adminnotification = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->adminnotification['message'],
            'type' => $this->adminnotification['type'],
        ];
    }
}
