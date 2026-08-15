<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'order_id',
        'rating',
        'review',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'rating' => 'integer',
    ];

    /**
     * User yang memberikan review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Produk yang direview
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Order tempat produk dibeli
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}