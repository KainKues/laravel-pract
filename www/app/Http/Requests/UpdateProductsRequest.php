<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductsRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
                return [
            'category_id' => [
                'sometimes',
                'exists:categories,id'
            ],
            'title' => [
                'sometimes',
                'string',
                'max:255',
            ]
            'description' => [
                'nullable',
                'string'
            ],
            'price' => [
                'sometimes',
                'numeric',
                'min:0',
            ]
            'stock_quantity' => [
                'sometimes',
                'integer',
                'min:0'
            ],
        ];
    }
}
