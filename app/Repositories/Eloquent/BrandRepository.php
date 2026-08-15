<?php

namespace App\Repositories\Eloquent;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;

class BrandRepository implements BrandRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Brand::latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Brand::findOrFail($id);
    }

    public function create(array $data)
    {
        return Brand::create($data);
    }

    public function update($id, array $data)
    {
        $brand = $this->find($id);
        $brand->update($data);

        return $brand;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}