<?php

namespace App\Repositories\Eloquent;

use App\Models\Cart;
use App\Models\Product;
use App\Repositories\Contracts\CartRepositoryInterface;

class CartRepository implements CartRepositoryInterface
{
    public function getByUser(int $userId)
    {
        return Cart::with('product.images')
            ->where('user_id', $userId)
            ->get();
    }
public function paginate($perPage = 10)
{
    return Cart::latest()->paginate($perPage);
}
    public function add(array $data)
    {
        $product = Product::findOrFail($data['product_id']);

        $cart = Cart::where('user_id', $data['user_id'])
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {

            $cart->qty += $data['qty'];

            $cart->subtotal = $cart->qty * $cart->price;

            $cart->save();

            return $cart;
        }

        return Cart::create([
            'user_id' => $data['user_id'],
            'product_id' => $product->id,
            'qty' => $data['qty'],
            'price' => $product->price,
            'subtotal' => $product->price * $data['qty']
        ]);
    }

    public function updateQty(int $id, int $qty)
    {
        $cart = Cart::findOrFail($id);

        $cart->qty = $qty;

        $cart->subtotal = $qty * $cart->price;

        $cart->save();

        return $cart;
    }

    public function remove(int $id)
    {
        return Cart::findOrFail($id)->delete();
    }

    public function clear(int $userId)
    {
        return Cart::where('user_id', $userId)->delete();
    }

    public function total(int $userId)
    {
        return Cart::where('user_id', $userId)
            ->sum('subtotal');
    }
}