<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;

class OrderController extends Controller
{
    protected OrderService $service;

    public function __construct(OrderService $service)
    {
        $this->service = $service;
    }

     /**
     * @OA\Get(
     *     path="/api/orders",
     *     tags={"Orders"},
     *     summary="Get Order List",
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
        return OrderResource::collection(
            $this->service->paginate(10)
        );
    }
    /**
 * @OA\Post(
 *     path="/api/orders",
 *     tags={"Orders"},
 *     summary="Checkout",
 *     security={{"sanctum":{}}},
 *
 *     @OA\Response(
 *         response=201,
 *         description="Order Created"
 *     )
 * )
 */

    public function store(StoreOrderRequest $request)
    {
        return new OrderResource(
            $this->service->create($request->validated())
        );
    }
    
        /**
     * @OA\Get(
     *     path="/api/orders/{id}",
     *     tags={"Orders"},
     *     summary="Order Detail",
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
     *         description="Order Not Found"
     *     )
     * )
     */

    public function show($id)
    {
        return new OrderResource(
            $this->service->find($id)
        );
    }

    /**
     * @OA\Put(
     *     path="/api/orders/{id}",
     *     tags={"Orders"},
     *     summary="Update Order Status",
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
     *                 property="status",
     *                 type="string",
     *                 example="paid"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Order Updated"
     *     )
     * )
     */

    public function update(UpdateOrderRequest $request, $id)
    {
        return new OrderResource(
            $this->service->update(
                $id,
                $request->validated()
            )
        );
    }
 /**
     * @OA\Delete(
     *     path="/api/orders/{id}",
     *     tags={"Orders"},
     *     summary="Delete Order",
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
     *         description="Order Deleted"
     *     )
     * )
     */
    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Order deleted successfully.'
        ]);
    }
}