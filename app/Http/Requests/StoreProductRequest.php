<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'    => 'required|exists:categories,id',
            'brand_id'       => 'nullable|exists:brands,id',
            'user_id'        => 'required|exists:users,id',

            'name'           => 'required|string|max:255',

            'description'    => 'nullable|string',

            'price'          => 'required|numeric|min:0',

            'cost_price'     => 'nullable|numeric|min:0',

            'discount_price' => 'nullable|numeric|min:0',

            'stock'          => 'required|integer|min:0',

            'minimum_stock'  => 'nullable|integer|min:0',

            'weight'         => 'nullable|numeric|min:0',

            'thumbnail'      => 'nullable|string',

            'status'         => 'boolean'
        ];
    }
}