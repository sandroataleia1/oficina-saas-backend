<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => ['sometimes', 'exists:customers,id'],
            'plate'       => [
                'sometimes', 'string', 'max:10',
                Rule::unique('vehicles', 'plate')->ignore($this->route('vehicle')),
            ],
            'model'   => ['sometimes', 'string', 'max:100'],
            'brand'   => ['sometimes', 'string', 'max:100'],
            'year'    => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'mileage' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
