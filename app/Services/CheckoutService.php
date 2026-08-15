<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function checkout(array $data)
    {
        return DB::transaction(function () use ($data) {

            $user = Auth::user();

            $cartItems = Cart::with('product')
                ->where('user_id', $user->id)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Cart is empty.');
            }

            $subtotal = $cartItems->sum('subtotal');

            $shipping = $data['shipping_cost'] ?? 0;

            $discount = $data['discount'] ?? 0;

            $grandTotal = $subtotal + $shipping - $discount;

            $order = Order::create([
                'invoice_no' => 'INV-' . now()->format('YmdHis'),
                'user_id' => $user->id,
                'shipping_address_id' => $data['shipping_address_id'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'status' => 'pending'
            ]);

            foreach ($cartItems as $cart) {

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
                'amount' => $grandTotal,
                'status' => 'pending'
            ]);

            Cart::where('user_id', $user->id)->delete();

            return $order->load([
                'items',
                'payment'
            ]);
        });
    }
}