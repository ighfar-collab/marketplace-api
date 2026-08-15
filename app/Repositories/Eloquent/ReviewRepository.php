<?php

namespace App\Repositories\Eloquent;

use App\Models\Review;
use App\Repositories\Contracts\ReviewRepositoryInterface;

class ReviewRepository implements ReviewRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Review::with([
            'user',
            'product',
            'order'
        ])->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Review::with([
            'user',
            'product',
            'order'
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Review::create($data);
    }

    public function update($id,array $data)
    {
        $review = $this->find($id);

        $review->update($data);

        return $review;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
    public function hasPurchased($userId, $productId, $orderId)
{
    return \App\Models\OrderItem::whereHas('order', function ($q) use ($userId, $orderId) {

        $q->where('id', $orderId)
          ->where('user_id', $userId);

    })
    ->where('product_id', $productId)
    ->exists();
}
public function hasReviewed($userId, $productId, $orderId)
{
    return Review::where([
        'user_id'=>$userId,
        'product_id'=>$productId,
        'order_id'=>$orderId
    ])->exists();
}
}