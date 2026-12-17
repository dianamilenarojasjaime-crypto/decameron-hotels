<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:255'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'nit' => ['required', 'string', 'max:20'],
            'max_rooms' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del hotel es obligatorio.',
            'address.required' => 'La direccion del hotel es obligatoria.',
            'city_id.exists' => 'La ciudad seleccionada no existe en el catalogo.',
            'nit.required' => 'El NIT es obligatorio.',
            'max_rooms.min' => 'El maximo de habitaciones debe ser al menos 1.',
        ];
    }
}
