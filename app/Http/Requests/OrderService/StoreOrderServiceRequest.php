<?php

namespace App\Http\Requests\OrderService;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderServiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id'         => ['required', 'exists:customers,id'],
            'vehicle_id'          => ['required', 'exists:vehicles,id'],
            'problem_description' => ['nullable', 'string'],
            'notes'               => ['nullable', 'string'],
        ];
    }
}
