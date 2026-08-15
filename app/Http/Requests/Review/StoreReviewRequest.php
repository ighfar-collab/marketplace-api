<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
   public function rules(): array
{
    return [

       
        'product_id'=>'required|exists:products,id',

        'order_id'=>'nullable|exists:orders,id',

        'rating'=>'required|integer|min:1|max:5',

        'review'=>'required|string|max:1000',

        'status'=>'boolean'

    ];
}
}
