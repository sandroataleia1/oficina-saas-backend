<?php

namespace App\Http\Requests\Vehicle;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'plate'       => ['required', 'string', 'max:10', 'unique:vehicles,plate'],
            'model'       => ['required', 'string', 'max:100'],
            'brand'       => ['required', 'string', 'max:100'],
            'year'        => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'mileage'     => ['nullable', 'integer', 'min:0'],
        ];
    }
}
