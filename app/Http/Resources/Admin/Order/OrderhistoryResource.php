<?php

namespace App\Http\Resources\Admin\Order;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderhistoryResource extends JsonResource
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
            'uniqid' => $this->uniqid ? $this->uniqid : '',
            'customer_name' => $this->customer_name ? $this->customer_name : '',
            'customer_phone' => $this->customer_phone ? $this->customer_phone : '',
            'total_items' => $this->total_items ? $this->total_items : '',
            'grandtotal' => $this->grandtotal ? number_format((float) ($this->grandtotal), 2, '.', '') : '',
            'mode' => $this->mode ? config('archive.mode')[$this->mode] : '',
            'current_credit_point_on_sale' => $this->current_credit_point ? $this->current_credit_point : 0,
            'redeemed' => $this->redeemed ? $this->redeemed : 0,
            'credited_point' => $this->credited_point ? $this->credited_point : 0,
            'cash' => $this->cash ? number_format((float) ($this->cash), 2, '.', '') : '',
            'card' => $this->card ? number_format((float) ($this->card), 2, '.', '') : '',
            'online' => $this->online ? number_format((float) ($this->online), 2, '.', '') : '',
            'is_saleeditable' => $this->created_at->diffInHours(Carbon::now()) < 1 ? true : false,
            'is_cancelled' => $this->salecancelmaster_id ? true : false,
            'created_at' => $this->created_at ? $this->created_at->format('d/m/Y h:i A') : '',
            'created_by' => $this->createdby?->name,
            'updated_at' => $this->updated_id ? $this->updated_at->format('d/m/Y h:i A') : '',
            'updated_by' => $this->updated_id ? $this->createdby?->name : '',
        ];
    }
}
