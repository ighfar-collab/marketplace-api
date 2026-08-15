<?php

namespace App\Repositories\Contracts;

interface CheckoutRepositoryInterface
{
    public function checkout(int $userId, array $data);

    public function orders(int $userId);

    public function orderDetail(int $orderId);

    public function cancel(int $orderId);
}