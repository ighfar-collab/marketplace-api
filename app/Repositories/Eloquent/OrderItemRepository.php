<?php

namespace App\Repositories\Eloquent;

use App\Models\OrderItem;
use App\Repositories\Contracts\OrderItemRepositoryInterface;

class OrderItemRepository implements OrderItemRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return OrderItem::with([
            'order',
            'product'
        ])->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return OrderItem::with([
            'order',
            'product'
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        return OrderItem::create($data);
    }

    public function update($id, array $data)
    {
        $orderItem = $this->find($id);

        $orderItem->update($data);

        return $orderItem;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}