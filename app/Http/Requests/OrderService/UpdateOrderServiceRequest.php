<?php

namespace App\Http\Requests\OrderService;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderServiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'problem_description' => ['nullable', 'string'],
            'diagnosis'           => ['nullable', 'string'],
            'notes'               => ['nullable', 'string'],
        ];
    }
}
