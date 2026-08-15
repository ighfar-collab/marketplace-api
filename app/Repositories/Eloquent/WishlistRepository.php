<?php

namespace App\Repositories\Eloquent;

use App\Models\Wishlist;
use App\Repositories\Contracts\WishlistRepositoryInterface;

class WishlistRepository implements WishlistRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Wishlist::with([
            'user',
            'product'
        ])->latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Wishlist::with([
            'user',
            'product'
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Wishlist::create($data);
    }

    public function update($id, array $data)
    {
        $wishlist = $this->find($id);

        $wishlist->update($data);

        return $wishlist;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}