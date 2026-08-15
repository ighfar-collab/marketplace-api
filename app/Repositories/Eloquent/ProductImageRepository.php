<?php

namespace App\Repositories\Eloquent;

use App\Models\ProductImage;
use App\Repositories\Contracts\ProductImageRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductImageRepository implements ProductImageRepositoryInterface
{
    public function upload(int $productId, UploadedFile $image, int $sort = 1)
    {
        $path = $image->store('products', 'public');

        return ProductImage::create([
            'product_id' => $productId,
            'image'      => $path,
            'sort'       => $sort,
        ]);
    }

public function uploadMultiple(
    int $productId,
    array $images
)
{
    return DB::transaction(function () use ($productId, $images) {

        $result = [];

        foreach ($images as $index => $image) {

            $path = $image->store(
                'products',
                'public'
            );

            $result[] = ProductImage::create([

                'product_id' => $productId,

                'image' => $path,

                'sort' => $index + 1

            ]);
        }

        return collect($result);

    });
}

    public function find(int $id)
    {
        return ProductImage::findOrFail($id);
    }

    public function getByProduct(int $productId)
    {
        return ProductImage::where('product_id', $productId)
            ->orderBy('sort')
            ->get();
    }

    public function delete(int $id)
    {
        $image = $this->find($id);

        if ($image->image && Storage::disk('public')->exists($image->image)) {
            Storage::disk('public')->delete($image->image);
        }

        return $image->delete();
    }
}