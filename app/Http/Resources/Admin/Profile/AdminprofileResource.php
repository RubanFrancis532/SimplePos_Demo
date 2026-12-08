<?php

namespace App\Http\Resources\Admin\Profile;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminprofileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'uuid' => $this->uuid ? $this->uuid : '',
            'name' => $this->name ? $this->name : '',
            'address' => $this->address ? $this->address : '',
            'phone' => $this->phone ? $this->phone : '',
            'email' => $this->email ? $this->email : '',
            'notification_count' => $this->notifications()->whereNull('read_at')->count(),
            'created_at' => $this->created_at ? $this->created_at : '',
            'updated_at' => $this->updated_at ? $this->updated_at : '',

        ];
    }

}
