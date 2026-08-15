<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProductImage",
 *     title="Product Image",
 *     required={"id","product_id","image"},
 *
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         example=1
 *     ),
 *
 *     @OA\Property(
 *         property="product_id",
 *         type="integer",
 *         example=5
 *     ),
 *
 *     @OA\Property(
 *         property="image",
 *         type="string",
 *         example="products/image1.jpg"
 *     ),
 *
 *     @OA\Property(
 *         property="sort",
 *         type="integer",
 *         example=1
 *     ),
 *
 *     @OA\Property(
 *         property="created_at",
 *         type="string",
 *         format="date-time"
 *     ),
 *
 *     @OA\Property(
 *         property="updated_at",
 *         type="string",
 *         format="date-time"
 *     )
 * )
 */
class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image',
        'sort'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}