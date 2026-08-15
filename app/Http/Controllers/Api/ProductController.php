<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $service
    ) {}
 /**
     * @OA\Get(
     *     path="/api/products",
     *     tags={"Products"},
     *     summary="List Products",
     *     operationId="getProducts",
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     )
     * )
     */
    public function index(Request $request)
    {
        if($request->hasAny([
            'keyword',
            'category_id',
            'brand_id',
            'status',
            'min_price',
            'max_price',
            'sort'
        ])){
            return ProductResource::collection(
                $this->service->search($request->all())
            );
        }

        return ProductResource::collection(
            $this->service->paginate()
        );
    }
/**
 * @OA\Post(
 *     path="/api/products",
 *     tags={"Products"},
 *     summary="Create Product",
 *     security={{"sanctum":{}}},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 required={"name","price","stock","image"},
 *                 @OA\Property(property="name",type="string"),
 *                 @OA\Property(property="price",type="number"),
 *                 @OA\Property(property="stock",type="integer"),
 *                 @OA\Property(property="description",type="string"),
 *                 @OA\Property(
 *                     property="image",
 *                     type="string",
 *                     format="binary"
 *                 )
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Created"
 *     )
 * )
 */
    public function store(StoreProductRequest $request)
    {
        return new ProductResource(
            $this->service->store(
                $request->validated()
            )
        );
    }

    /**
     * @OA\Get(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="Detail Product",
     *     operationId="showProduct",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found"
     *     )
     * )
     */
    public function show($id)
    {
        return new ProductResource(
            $this->service->show($id)
        );
    }
 /**
     * @OA\Put(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="Update Product",
     *     operationId="updateProduct",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             @OA\Property(property="category_id", type="integer", example=1),
     *             @OA\Property(property="brand_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Samsung S25"),
     *             @OA\Property(property="slug", type="string", example="samsung-s25"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="price", type="number", example=16000000),
     *             @OA\Property(property="stock", type="integer", example=20),
     *             @OA\Property(property="weight", type="number", example=0.40),
     *             @OA\Property(property="status", type="boolean", example=true)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Updated"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found"
     *     )
     * )
     */
    public function update(UpdateProductRequest $request,$id)
    {
        return new ProductResource(
            $this->service->update(
                $id,
                $request->validated()
            )
        );
    }
  /**
     * @OA\Delete(
     *     path="/api/products/{id}",
     *     tags={"Products"},
     *     summary="Delete Product",
     *     operationId="deleteProduct",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Deleted"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Not Found"
     *     )
     * )
     */
    public function destroy($id)
    {
        $this->service->destroy($id);

        return response()->json([
            'message'=>'Product deleted successfully'
        ]);
    }
}