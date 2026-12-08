<?php

namespace App\Http\Resources\Admin\Order;

use App\Http\Resources\Admin\Order\ShoworderitemResource;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ShoworderResource extends JsonResource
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
            'uniqid' => $this->uniqid ? $this->uniqid : '',
            'uuid' => $this->uuid ? $this->uuid : '',
            'customer_uuid' => $this->customer_id ? $this->customer->uuid : '',
            'customer_name' => $this->customer_name ? $this->customer_name : '',
            'customer_phone' => $this->customer_phone ? $this->customer_phone : '',
            'customer_email' => $this->customer_id ? $this->customer->email : '',
            'total_items' => $this->total_items ? $this->total_items : '',
            'sub_total' => $this->sub_total ? number_format((float) $this->sub_total, 2, '.', '') : '',
            'extra_charges' => $this->extra_charges ? number_format((float) $this->extra_charges, 2, '.', '') : '',
            'discount' => $this->discount ? number_format((float) $this->discount, 2, '.', '') : '',
            'total' => $this->total ? number_format((float) $this->total, 2, '.', '') : '',
            'roundoff' => $this->roundoff ? number_format((float) $this->roundoff, 2, '.', '') : '',
            'received_amount' => $this->received_amount ? number_format((float) $this->received_amount, 2, '.', '') : '',
            'remaining_amount' => $this->remaining_amount ? number_format((float) $this->remaining_amount, 2, '.', '') : '',
            'grandtotal' => $this->grandtotal ? number_format((float) $this->grandtotal, 2, '.', '') : '',
            'mode' => $this->mode ? config('archive.mode')[$this->mode] : '',
            'current_credit_point_on_sale' => $this->current_credit_point ? $this->current_credit_point : 0,
            'redeemed' => $this->redeemed ? $this->redeemed : 0,
            'credited_point' => $this->credited_point ? $this->credited_point : 0,
            'cash' => $this->cash ? number_format((float) $this->cash, 2, '.', '') : '',
            'card' => $this->card ? number_format((float) $this->card, 2, '.', '') : '',
            'online' => $this->online ? number_format((float) $this->online, 2, '.', '') : '',
            'cgst' => $this->cgst ? number_format((float) $this->cgst, 2, '.', '') : '',
            'sgst' => $this->sgst ? number_format((float) $this->sgst, 2, '.', '') : '',
            'vat' => $this->vat ? number_format((float) $this->vat, 2, '.', '') : '',
            'taxamt' => $this->taxamt ? number_format((float) $this->taxamt, 2, '.', '') : '',
            'taxableamt' => $this->taxableamt ? number_format((float) $this->taxableamt, 2, '.', '') : '',
            'is_saleeditable' => $this->created_at->diffInHours(Carbon::now()) < 1 ? true : false,
            'is_cancelled' => $this->salecancelmaster_id ? true : false,
            'cancelled_reason' => $this->salecancelmaster_id ? $this->salecancelmaster->name : '',
            'cancelled_note' => $this->salecancelmaster_id ? $this->cancelnote : '',
            'cancelled_by' => $this->salecancelmaster_id ? $this->canceledby->name : '',
            'cancelled_at' => $this->salecancelmaster_id ? Carbon::parse($this->canceled_at)->format('d/m/Y h:i A') : '',
            'created_at' => $this->created_at ? $this->created_at->format('d/m/Y h:i A') : '',
            'created_by' => $this->createdby?->name,
            'updated_at' => $this->updated_id ? $this->updated_at->format('d/m/Y h:i A') : '',
            'updated_by' => $this->updated_id ? $this->updatedby?->name : '',
            'orderlist' => ShoworderitemResource::collection($this->saleitem),
        ];
    }
}
