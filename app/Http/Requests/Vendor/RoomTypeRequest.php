<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $w = $this->user()?->wisma;
        return $w && $w->status === 'approved';
    }

    public function rules(): array
    {
        $room = $this->route('room');

        return [
            'name' => [
                'required', 'string', 'max:80',
                Rule::unique('room_types', 'name')
                    ->where('wisma_id', $this->user()->wisma->id)
                    ->ignore($room?->id),
            ],
            'price'       => ['required', 'integer', 'min:50000', 'max:50000000'],
            'stock'       => ['required', 'integer', 'min:0', 'max:500'],
            'capacity'    => ['required', 'integer', 'min:1', 'max:10'],
            'facilities'  => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama tipe kamar', 'price' => 'harga', 'stock' => 'stok', 'capacity' => 'kapasitas'];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Tipe kamar dengan nama ini sudah ada.',
            'price.min'   => 'Harga minimal Rp 50.000 per malam.',
        ];
    }
}
