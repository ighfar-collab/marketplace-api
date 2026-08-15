<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Http\Resources\CartResource;
use App\Services\CartService;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display a listing.
     */

    /**
 * @OA\Get(
 *     path="/api/carts",
 *     tags={"Carts"},
 *     summary="List Cart",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Response(
 *         response=200,
 *         description="Success"
 *     )
 * )
 */
    public function index()
    {
        $carts = $this->cartService->paginate(10);

        return CartResource::collection($carts);
    }

    /**
     * Store a newly created resource.
     */
    /**
 * @OA\Post(
 *     path="/api/carts",
 *     tags={"Carts"},
 *     summary="Add Product To Cart",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"product_id","qty"},
 *
 *             @OA\Property(
 *                 property="product_id",
 *                 type="integer",
 *                 example=3
 *             ),
 *
 *             @OA\Property(
 *                 property="qty",
 *                 type="integer",
 *                 example=2
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Cart Created"
 *     ),
 *
 *     @OA\Response(
 *         response=422,
 *         description="Validation Error"
 *     )
 * )
 */
    public function store(StoreCartRequest $request)
    {
        $cart = $this->cartService->create($request->validated());

        return new CartResource($cart);
    }

    /**
     * Display the specified resource.
     */
    /**
 * @OA\Get(
 *     path="/api/carts/{id}",
 *     tags={"Carts"},
 *     summary="Detail Cart",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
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
 *         description="Cart Not Found"
 *     )
 * )
 */
    public function show(int $id)
    {
        $cart = $this->cartService->find($id);

        return new CartResource($cart);
    }

    /**
     * Update the specified resource.
     */

/**
 * @OA\Put(
 *     path="/api/carts/{id}",
 *     tags={"Carts"},
 *     summary="Update Cart",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *
 *             @OA\Property(
 *                 property="qty",
 *                 type="integer",
 *                 example=5
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Updated"
 *     )
 * )
 */
    public function update(UpdateCartRequest $request, int $id)
    {
        $cart = $this->cartService->update(
            $id,
            $request->validated()
        );

        return new CartResource($cart);
    }

    /**
     * Remove the specified resource.
     */
    
/**
 * @OA\Delete(
 *     path="/api/carts/{id}",
 *     tags={"Carts"},
 *     summary="Delete Cart",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Deleted"
 *     )
 * )
 */
    public function destroy(int $id)
    {
        $this->cartService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Cart deleted successfully.'
        ]);
    }
}