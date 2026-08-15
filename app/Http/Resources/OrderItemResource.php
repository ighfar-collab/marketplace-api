<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'qty' => $this->qty,
            'price' => $this->price,
            'subtotal' => $this->subtotal,
            'order' => $this->order,
            'product' => $this->product,
            'created_at' => $this->created_at,
        ];
    }
}