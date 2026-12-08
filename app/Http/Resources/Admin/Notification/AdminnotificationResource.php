<?php

namespace App\Http\Resources\Admin\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminnotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'message' => $this->data['message'],
            'type' => $this->data['type'],
            'is_read' => $this->read_at ? 1 : 0,
            'created_at' => $this->created_at->format('d-m-Y H:i A'),
        ];
    }
}
