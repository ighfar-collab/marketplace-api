<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    protected ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    /**
     * Display a listing of the resource.
     */
       /**
     * @OA\Get(
     *     path="/api/reviews",
     *     tags={"Reviews"},
     *     summary="List Reviews",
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
        $reviews = $this->reviewService->paginate(10);

        return ReviewResource::collection($reviews);
    }

    /**
     * Store a newly created resource.
     */

    /**
     * @OA\Post(
     *     path="/api/reviews",
     *     tags={"Reviews"},
     *     summary="Create Review",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"product_id","order_id","rating","review"},
     *
     *             @OA\Property(
     *                 property="product_id",
     *                 type="integer",
     *                 example=5
     *             ),
     *
     *             @OA\Property(
     *                 property="order_id",
     *                 type="integer",
     *                 example=10
     *             ),
     *
     *             @OA\Property(
     *                 property="rating",
     *                 type="integer",
     *                 minimum=1,
     *                 maximum=5,
     *                 example=5
     *             ),
     *
     *             @OA\Property(
     *                 property="review",
     *                 type="string",
     *                 example="Produk sangat bagus, pengiriman cepat."
     *             ),
     *
     *             @OA\Property(
    *               property="status",
   * type="string",
  *  enum={"pending","approved","rejected"},
 *   example="pending"
*)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Review Created"
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     )
     * )
     */
   public function store(StoreReviewRequest $request)
{
    try{

        $review = $this->reviewService
            ->create($request->validated());

        return new ReviewResource($review);

    }catch(\Exception $e){

        return response()->json([
            'success'=>false,
            'message'=>$e->getMessage()
        ],422);

    }
}
    /**
     * Display the specified resource.
     */
     /**
     * @OA\Get(
     *     path="/api/reviews/{id}",
     *     tags={"Reviews"},
     *     summary="Review Detail",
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
     *         description="Review Not Found"
     *     )
     * )
     */
    public function show($id)
    {
        $review = $this->reviewService->find($id);

        return new ReviewResource($review);
    }

    /**
     * Update the specified resource.
     */

    /**
     * @OA\Put(
     *     path="/api/reviews/{id}",
     *     tags={"Reviews"},
     *     summary="Update Review",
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
     *                 property="rating",
     *                 type="integer",
     *                 minimum=1,
     *                 maximum=5,
     *                 example=4
     *             ),
     *
     *             @OA\Property(
     *                 property="review",
     *                 type="string",
     *                 example="Produk bagus, tetapi pengiriman agak lambat."
     *             ),
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="string",
     *                 example="approved"
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Review Updated"
     *     )
     * )
     */
    public function update(UpdateReviewRequest $request, $id)
    {
        $review = $this->reviewService->update(
            $id,
            $request->validated()
        );

        return (new ReviewResource($review))
            ->additional([
                'success' => true,
                'message' => 'Review updated successfully.'
            ]);
    }

    /**
     * Remove the specified resource.
     */

    /**
     * @OA\Delete(
     *     path="/api/reviews/{id}",
     *     tags={"Reviews"},
     *     summary="Delete Review",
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
     *         description="Review Deleted"
     *     )
     * )
     */
    public function destroy($id): JsonResponse
    {
        $this->reviewService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully.'
        ]);
    }
}