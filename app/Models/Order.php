<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'user_id',
        'shipping_address_id',
        'subtotal',
        'shipping_cost',
        'discount',
        'grand_total',
        'status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    /**
     * Order belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Shipping Address
     */
    public function address()
    {
        return $this->belongsTo(Address::class, 'shipping_address_id');
    }

    /**
     * Order has many items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Order has one payment
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    public function reviews()
{
    return $this->hasMany(Review::class);
}
}