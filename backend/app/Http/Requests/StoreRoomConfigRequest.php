<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomConfigRequest extends FormRequest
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
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'room_type_id.exists' => 'El tipo de habitacion no existe en el catalogo.',
            'accommodation_id.exists' => 'La acomodacion no existe en el catalogo.',
            'quantity.min' => 'La cantidad de habitaciones debe ser al menos 1.',
        ];
    }
}
