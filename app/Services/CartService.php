<?php

namespace App\Services;

use App\Repositories\Contracts\CartRepositoryInterface;

class CartService
{
    protected CartRepositoryInterface $cartRepository;

    public function __construct(CartRepositoryInterface $cartRepository)
    {
        $this->cartRepository = $cartRepository;
    }

    public function paginate($perPage = 10)
    {
        return $this->cartRepository->paginate($perPage);
    }

    public function create(array $data)
    {
        return $this->cartRepository->create($data);
    }

    public function find($id)
    {
        return $this->cartRepository->find($id);
    }

    public function update($id, array $data)
    {
        return $this->cartRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->cartRepository->delete($id);
    }
}