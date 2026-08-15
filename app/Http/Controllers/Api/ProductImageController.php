<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    /**
 * @OA\Post(
 *     path="/api/products/{product}/images",
 *     operationId="uploadProductImage",
 *     tags={"Product Images"},
 *     summary="Upload gambar produk",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="product",
 *         in="path",
 *         required=true,
 *         description="ID Product",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 required={"image"},
 *
 *                 @OA\Property(
 *                     property="image",
 *                     type="string",
 *                     format="binary",
 *                     description="File gambar"
 *                 ),
 *
 *                 @OA\Property(
 *                     property="sort",
 *                     type="integer",
 *                     example=1
 *                 )
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Upload berhasil",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Upload berhasil"),
 *             @OA\Property(
 *                 property="data",
 *                 ref="#/components/schemas/ProductImage"
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=422,
 *         description="Validation Error"
 *     ),
 *
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     )
 * )
 */
    public function store(
        UploadProductImageRequest $request,
        Product $product
    )
    {
        $path = $request
            ->file('image')
            ->store('products','public');

        $image = ProductImage::create([
            'product_id'=>$product->id,
            'image'=>$path,
            'sort'=>$request->sort ?? 1
        ]);

        return response()->json([
            'message'=>'Upload berhasil',
            'data'=>$image
        ],201);
    }
/**
 * @OA\Delete(
 *     path="/api/product-images/{image}",
 *     operationId="deleteProductImage",
 *     tags={"Product Images"},
 *     summary="Hapus gambar produk",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="image",
 *         in="path",
 *         required=true,
 *         description="ID Product Image",
 *         @OA\Schema(type="integer", example=5)
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Image berhasil dihapus",
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="message",
 *                 type="string",
 *                 example="Image deleted"
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=404,
 *         description="Image tidak ditemukan"
 *     ),
 *
 *     @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     )
 * )
 */
    public function destroy(ProductImage $image)
    {
        Storage::disk('public')->delete($image->image);

        $image->delete();

        return response()->json([
            'message'=>'Image deleted'
        ]);
    }
}