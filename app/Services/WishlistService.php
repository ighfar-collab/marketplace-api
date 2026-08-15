<?php

namespace App\Services;

use App\Repositories\Contracts\WishlistRepositoryInterface;

class WishlistService
{
    protected $wishlistRepository;

    public function __construct(WishlistRepositoryInterface $wishlistRepository)
    {
        $this->wishlistRepository = $wishlistRepository;
    }

    public function paginate($perPage = 10)
    {
        return $this->wishlistRepository->paginate($perPage);
    }

    public function find($id)
    {
        return $this->wishlistRepository->find($id);
    }

    public function create(array $data)
    {
        return $this->wishlistRepository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->wishlistRepository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->wishlistRepository->delete($id);
    }
}