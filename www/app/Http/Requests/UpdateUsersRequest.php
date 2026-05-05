<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUsersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => [
                'sometimes',
                'string',
                'max:255',
            ]
            'role' => [
                'sometimes',
                'in:admin,editor,viewer'
            ],
            'is_active' => 'boolean',
        ];
    }
}
