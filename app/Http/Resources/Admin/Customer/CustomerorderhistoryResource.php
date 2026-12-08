<?php

namespace App\Http\Resources\Admin\Customer;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerorderhistoryResource extends JsonResource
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
            'total_items' => $this->total_items ? $this->total_items : '',
            'grandtotal' => $this->grandtotal ? number_format((float) ($this->grandtotal), 2, '.', '') : '',
            'mode' => $this->mode ? config('archive.mode')[$this->mode] : '',
            'current_credit_point_on_sale' => $this->current_credit_point ? $this->current_credit_point : '',
            'redeemed' => $this->redeemed ? $this->redeemed : '',
            'credited_point' => $this->credited_point ? $this->credited_point : '',
            'cash' => $this->cash ? $this->cash : '',
            'card' => $this->card ? $this->card : '',
            'online' => $this->online ? $this->online : '',
        ];
    }
}
