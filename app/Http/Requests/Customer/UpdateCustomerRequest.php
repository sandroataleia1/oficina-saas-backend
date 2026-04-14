<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'     => ['sometimes', 'required', 'string', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'document' => [
                'nullable', 'string', 'max:20',
                Rule::unique('customers', 'document')->ignore($this->route('customer')),
            ],
        ];
    }
}
