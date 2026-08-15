<?php

namespace App\Services;

use App\Repositories\Contracts\ProductImageRepositoryInterface;
use Illuminate\Http\UploadedFile;

class ProductImageService
{
    public function __construct(
        protected ProductImageRepositoryInterface $repository
    ) {
    }

    public function upload(int $productId, UploadedFile $image, int $sort = 1)
    {
        return $this->repository->upload($productId, $image, $sort);
    }
public function uploadMultiple(
    int $productId,
    array $images
)
{
    return $this->repository
                ->uploadMultiple(
                    $productId,
                    $images
                );
}
    public function destroy(int $id)
    {
        return $this->repository->delete($id);
    }

    public function find(int $id)
    {
        return $this->repository->find($id);
    }

    public function getByProduct(int $productId)
    {
        return $this->repository->getByProduct($productId);
    }
}