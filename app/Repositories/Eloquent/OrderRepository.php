<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Order::with([
            'user',
            'address',
            'items',
            'payment'
        ])->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Order::with([
            'user',
            'address',
            'items',
            'payment'
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Order::create($data);
    }

    public function update($id, array $data)
    {
        $order = $this->find($id);

        $order->update($data);

        return $order;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}