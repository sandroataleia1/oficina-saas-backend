<?php

namespace App\Http\Requests\OrderService;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'type'       => ['required', Rule::in(['service', 'product'])],
            'item_id'    => ['required', 'integer'],
            'quantity'   => ['nullable', 'integer', 'min:1'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
