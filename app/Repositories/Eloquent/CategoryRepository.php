<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Category::latest()->paginate($perPage);
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = $this->find($id);

        $category->update($data);

        return $category;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}