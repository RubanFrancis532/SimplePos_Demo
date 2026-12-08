<?php

namespace App\Repository\Admin\Api\Businesslogic\Notification;

use App\Http\Resources\Admin\Notification\AdminnotificationCollection;
use App\Repository\Admin\Api\Interfacelayer\Notification\IAdminnotificationApiRepository;

class AdminnotificationApiRepository implements IAdminnotificationApiRepository
{
    public function adminnotificationlist()
    {
        return [true,
            new AdminnotificationCollection(auth()->user()
                    ->notifications()
                    ->latest()
                    ->paginate(15)),
            'Notification List'];
    }

    public function adminnotificationmarkasread(): array
    {
        return [true,
            auth()->user()->unreadNotifications->markAsRead(),
            'Mark As Read Notification'];
    }
}
