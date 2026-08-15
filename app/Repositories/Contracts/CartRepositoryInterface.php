<?php

namespace App\Repositories\Contracts;

interface CartRepositoryInterface
{
    public function getByUser(int $userId);

    public function add(array $data);

    public function updateQty(int $id, int $qty);

    public function remove(int $id);

    public function clear(int $userId);

    public function total(int $userId);
}