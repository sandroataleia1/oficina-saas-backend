<?php

namespace App\Http\Requests\OrderService;

use App\Models\OrderService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(OrderService::STATUS_FLOW))],
            'note'   => ['nullable', 'string', 'max:1000'],
        ];
    }
}
