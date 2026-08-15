<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'user_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'cost_price',
        'discount_price',
        'stock',
        'minimum_stock',
        'weight',
        'thumbnail',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'status' => 'boolean',
    ];
    public function averageRating()
{
    return $this->reviews()->avg('rating');
}
    public function totalReviews()
{
    return $this->reviews()->count();
}
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
public function reviews()
{
    return $this->hasMany(Review::class);
}
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}
}