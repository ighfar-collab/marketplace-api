<?php

namespace App\Repositories\Contracts;

use Illuminate\Http\UploadedFile;

interface ProductImageRepositoryInterface
{
    public function upload(int $productId, UploadedFile $image, int $sort = 1);

    public function delete(int $id);

    public function find(int $id);

    public function getByProduct(int $productId);

    public function uploadMultiple(
    int $productId,
    array $images
);
}