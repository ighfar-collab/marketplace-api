<?php

namespace App\Repositories\Eloquent;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\CheckoutRepositoryInterface;

class CheckoutRepository implements CheckoutRepositoryInterface
{
    public function checkout(int $userId, array $data)
    {
        return DB::transaction(function () use ($userId, $data) {

            $carts = Cart::with('product')
                ->where('user_id', $userId)
                ->get();

            if ($carts->isEmpty()) {
                throw new \Exception('Cart is empty.');
            }

            $subtotal = $carts->sum('subtotal');

            $shipping = $data['shipping_cost'] ?? 0;

            $discount = $data['discount'] ?? 0;

            $grandTotal = $subtotal + $shipping - $discount;

            $order = Order::create([

                'invoice_no' => 'INV-' . now()->format('YmdHis') . rand(1000,9999),

                'user_id' => $userId,

                'shipping_address_id' => $data['shipping_address_id'],

                'subtotal' => $subtotal,

                'shipping_cost' => $shipping,

                'discount' => $discount,

                'grand_total' => $grandTotal,

                'status' => 'pending'

            ]);

            foreach ($carts as $cart) {

                if ($cart->qty > $cart->product->stock) {
                    throw new \Exception(
                        "Stock {$cart->product->name} not enough."
                    );
                }

                OrderItem::create([

                    'order_id' => $order->id,

                    'product_id' => $cart->product_id,

                    'qty' => $cart->qty,

                    'price' => $cart->price,

                    'subtotal' => $cart->subtotal

                ]);

                Product::where('id', $cart->product_id)
                    ->decrement('stock', $cart->qty);
            }

            Payment::create([

                'order_id' => $order->id,

                'method' => $data['payment_method'],

                'amount' => $grandTotal,

                'status' => 'pending'

            ]);

            Cart::where('user_id', $userId)->delete();

            return $order->load([
                'items.product',
                'payment'
            ]);
        });
    }

    public function orders(int $userId)
    {
        return Order::with('items.product')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);
    }

    public function orderDetail(int $id)
    {
        return Order::with([
            'items.product',
            'payment',
            'shippingAddress'
        ])->findOrFail($id);
    }

    public function cancel(int $id)
    {
        $order = Order::with('items')->findOrFail($id);

        if ($order->status !== 'pending') {
            throw new \Exception('Order cannot be cancelled.');
        }

        DB::transaction(function () use ($order) {

            foreach ($order->items as $item) {
                Product::where('id', $item->product_id)
                    ->increment('stock', $item->qty);
            }

            $order->update([
                'status' => 'cancelled'
            ]);

            $order->payment()->update([
                'status' => 'failed'
            ]);

        });

        return $order;
    }
}