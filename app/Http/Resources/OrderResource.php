<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_no' => $this->invoice_no,
            'subtotal' => $this->subtotal,
            'shipping_cost' => $this->shipping_cost,
            'discount' => $this->discount,
            'grand_total' => $this->grand_total,
            'status' => $this->status,

            'user' => $this->user,

            'address' => $this->address,

            'items' => $this->items,

            'payment' => $this->payment,

            'created_at' => $this->created_at,
        ];
    }
}