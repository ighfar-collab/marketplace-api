<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Services\BrandService;

class BrandController extends Controller
{
    public function __construct(
        protected BrandService $service
    ) {
    }
  
  /**
     * @OA\Get(
     *     path="/api/brands",
     *     tags={"Brands"},
     *     summary="Get Brand List",
     *     operationId="getBrands",
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Items per page",
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     )
     * )
     */
    public function index()
    {
        return BrandResource::collection(
            $this->service->paginate()
        );
    }
 /**
     * @OA\Post(
     *     path="/api/brands",
     *     tags={"Brands"},
     *     summary="Create Brand",
     *     operationId="storeBrand",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"name"},
     *
     *             @OA\Property(
     *                 property="name",
     *                 type="string",
     *                 example="Apple"
     *             ),
     *
     *             @OA\Property(
     *                 property="slug",
     *                 type="string",
     *                 example="apple"
     *             ),
     *
     *         
     *             @OA\Property(
     *                 property="status",
     *                 type="boolean",
     *                 example=true
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Brand Created"
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     )
     * )
     */
    public function store(StoreBrandRequest $request)
    {
        $brand = $this->service->store($request->validated());

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201);
    }
    
    /**
     * @OA\Get(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Get Brand Detail",
     *     operationId="showBrand",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Brand ID",
     *
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Brand Not Found"
     *     )
     * )
     */

    public function show($id)
    {
        return new BrandResource(
            $this->service->show($id)
        );
    }

    /**
     * @OA\Put(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Update Brand",
     *     operationId="updateBrand",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Brand ID",
     *
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="name",
     *                 type="string",
     *                 example="Samsung"
     *             ),
     *
     *             @OA\Property(
     *                 property="slug",
     *                 type="string",
     *                 example="samsung"
     *             ),
     *
     *             @OA\Property(
     *                 property="description",
     *                 type="string",
     *                 example="Samsung Electronics"
     *             ),
     *
     *             @OA\Property(
     *                 property="status",
     *                 type="boolean",
     *                 example=true
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Brand Updated"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Brand Not Found"
     *     )
     * )
     */
    public function update(UpdateBrandRequest $request, $id)
    {
        return new BrandResource(
            $this->service->update($id, $request->validated())
        );
    }
 /**
     * @OA\Delete(
     *     path="/api/brands/{id}",
     *     tags={"Brands"},
     *     summary="Delete Brand",
     *     operationId="deleteBrand",
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Brand ID",
     *
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Brand Deleted"
     *     ),
     *
     *     @OA\Response(
     *         response=404,
     *         description="Brand Not Found"
     *     )
     * )
     */
    public function destroy($id)
    {
        $this->service->destroy($id);

        return response()->json([
            'message' => 'Brand deleted successfully'
        ]);
    }
}