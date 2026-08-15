<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
       return [

    'id'=>$this->id,

    'rating'=>$this->rating,

    'review'=>$this->review,

    'status'=>$this->status,

    'user'=>$this->user,

    'product'=>$this->product,

    'order'=>$this->order,

    'created_at'=>$this->created_at,
];
    }
}
