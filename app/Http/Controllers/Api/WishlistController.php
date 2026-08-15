<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wishlist\StoreWishlistRequest;
use App\Http\Requests\Wishlist\UpdateWishlistRequest;
use App\Http\Resources\WishlistResource;
use App\Services\WishlistService;

class WishlistController extends Controller
{
    protected WishlistService $wishlistService;

    public function __construct(WishlistService $wishlistService)
    {
        $this->wishlistService = $wishlistService;
    }

    /**
     * Display a listing.
     */
    /**
 * @OA\Get(
 *     path="/api/wishlists",
 *     operationId="getWishlists",
 *     tags={"Wishlist"},
 *     summary="Menampilkan daftar wishlist user",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Berhasil",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(
 *                 property="data",
 *                 type="array",
 *                 @OA\Items(ref="#/components/schemas/Wishlist")
 *             )
 *         )
 *     ),
 *     @OA\Response(response=401, description="Unauthorized")
 * )
 */
    public function index()
    {
        $wishlists = $this->wishlistService->paginate(10);

        return WishlistResource::collection($wishlists);
    }

    /**
     * Store a newly created resource.
     */
    /**
 * @OA\Post(
 *     path="/api/wishlists",
 *     operationId="storeWishlist",
 *     tags={"Wishlist"},
 *     summary="Menambahkan produk ke wishlist",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"product_id"},
 *             @OA\Property(property="product_id", type="integer", example=5)
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Wishlist berhasil ditambahkan",
 *         @OA\JsonContent(ref="#/components/schemas/Wishlist")
 *     ),
 *
 *     @OA\Response(response=400, description="Produk sudah ada di wishlist"),
 *     @OA\Response(response=401, description="Unauthorized")
 * )
 */
    public function store(StoreWishlistRequest $request)
    {
        $wishlist = $this->wishlistService->create($request->validated());

        return new WishlistResource($wishlist);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $wishlist = $this->wishlistService->find($id);

        return new WishlistResource($wishlist);
    }

    /**
     * Update the specified resource.
     */
    public function update(UpdateWishlistRequest $request, $id)
    {
        $wishlist = $this->wishlistService->update(
            $id,
            $request->validated()
        );

        return new WishlistResource($wishlist);
    }

    /**
     * Remove the specified resource.
     */
    /**
 * @OA\Delete(
 *     path="/api/wishlists/{id}",
 *     operationId="deleteWishlist",
 *     tags={"Wishlist"},
 *     summary="Menghapus wishlist",
 *     security={{"bearerAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID Wishlist",
 *         @OA\Schema(type="integer")
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Wishlist berhasil dihapus",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Wishlist deleted successfully")
 *         )
 *     ),
 *
 *     @OA\Response(response=404, description="Wishlist tidak ditemukan")
 * )
 */
    public function destroy($id)
    {
        $this->wishlistService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Wishlist deleted successfully.'
        ]);
    }
}