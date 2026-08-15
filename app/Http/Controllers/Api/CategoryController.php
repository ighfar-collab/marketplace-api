<?php
namespace App\Http\Controllers\Api;

use App\Services\CategoryService;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $service
    ){}
    /**
 * @OA\Get(
 *     path="/api/categories",
 *     tags={"Categories"},
 *     summary="Get Categories",
 *
 *     @OA\Response(
 *         response=200,
 *         description="Success"
 *     )
 * )
 */

    public function index()
    {

        return CategoryResource::collection(
            $this->service->paginate()
        );
    }
/**
 * @OA\Post(
 *     path="/api/categories",
 *     tags={"Categories"},
 *     summary="Create Category",
 *     security={{"sanctum":{}}},
 *
 *     @OA\RequestBody(
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name",type="string",example="Electronics")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Created"
 *     )
 * )
 */
    public function store(StoreCategoryRequest $request)
    {
        return new CategoryResource(
            $this->service->store($request->validated())
        );
    }

    public function show($id)
    {
        return new CategoryResource(
            $this->service->show($id)
        );
    }
/**
 * @OA\Put(
 *     path="/api/categories/{id}",
 *     tags={"Categories"},
 *     summary="Update Category",
 *     security={{"sanctum":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *
 *     @OA\RequestBody(
 *         @OA\JsonContent(
 *             @OA\Property(property="name",type="string")
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Updated"
 *     )
 * )
 */
    public function update(UpdateCategoryRequest $request,$id)
    {
        return new CategoryResource(
            $this->service->update($id,$request->validated())
        );
    }
/**
 * @OA\Delete(
 *     path="/api/categories/{id}",
 *     tags={"Categories"},
 *     summary="Delete Category",
 *     security={{"sanctum":{}}},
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
    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'message'=>'Category deleted successfully'
        ]);
    }
}