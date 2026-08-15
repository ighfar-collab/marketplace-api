<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id'=>$this->id,

            'category'=>$this->category,

            'brand'=>$this->brand,

            'seller'=>$this->seller,

            'name'=>$this->name,

            'slug'=>$this->slug,

            'sku'=>$this->sku,

            'description'=>$this->description,

            'price'=>$this->price,

            'cost_price'=>$this->cost_price,

            'discount_price'=>$this->discount_price,

            'stock'=>$this->stock,

            'minimum_stock'=>$this->minimum_stock,

            'weight'=>$this->weight,

            'thumbnail'=>$this->thumbnail,

            'status'=>$this->status,
            
            'average_rating'=>$this->averageRating(),

            'total_reviews'=>$this->totalReviews(),

            'created_at'=>$this->created_at,

            'updated_at'=>$this->updated_at
        ];
    }
}