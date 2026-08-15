<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id'    => 'sometimes|exists:categories,id',
            'brand_id'       => 'nullable|exists:brands,id',
            'user_id'        => 'sometimes|exists:users,id',

            'name'           => 'sometimes|string|max:255',

            'description'    => 'nullable|string',

            'price'          => 'sometimes|numeric|min:0',

            'cost_price'     => 'nullable|numeric|min:0',

            'discount_price' => 'nullable|numeric|min:0',

            'stock'          => 'sometimes|integer|min:0',

            'minimum_stock'  => 'nullable|integer|min:0',

            'weight'         => 'nullable|numeric|min:0',

            'thumbnail'      => 'nullable|string',

            'status'         => 'boolean'
        ];
    }
}
