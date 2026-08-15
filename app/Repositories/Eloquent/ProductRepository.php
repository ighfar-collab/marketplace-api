<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate($perPage = 10)
    {
        return Product::with([
                'category',
                'brand',
                'seller'
            ])
            ->latest()
            ->paginate($perPage);
    }

    public function find($id)
    {
        return Product::with([
                'category',
                'brand',
                'seller',
                'images'
            ])
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['slug'] = Str::slug($data['name']);

        $data['sku'] = 'SKU'.str_pad(
            Product::count()+1,
            6,
            '0',
            STR_PAD_LEFT
        );

        return Product::create($data);
    }

    public function update($id, array $data)
    {
        $product = $this->find($id);

        if(isset($data['name'])){
            $data['slug']=Str::slug($data['name']);
        }

        $product->update($data);

        return $product;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    public function search(array $filters)
    {
        $query = Product::query()
            ->with(['category','brand']);

        if(isset($filters['keyword'])){
            $query->where('name','like','%'.$filters['keyword'].'%');
        }

        if(isset($filters['category_id'])){
            $query->where('category_id',$filters['category_id']);
        }

        if(isset($filters['brand_id'])){
            $query->where('brand_id',$filters['brand_id']);
        }

        if(isset($filters['status'])){
            $query->where('status',$filters['status']);
        }

        if(isset($filters['min_price'])){
            $query->where('price','>=',$filters['min_price']);
        }

        if(isset($filters['max_price'])){
            $query->where('price','<=',$filters['max_price']);
        }

        if(isset($filters['sort'])){

            switch($filters['sort']){

                case 'price':
                    $query->orderBy('price');
                    break;

                case '-price':
                    $query->orderByDesc('price');
                    break;

                case 'name':
                    $query->orderBy('name');
                    break;

                default:
                    $query->latest();
            }
        }

        return $query->paginate(10);
    }
}