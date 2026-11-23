<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    // Batas kasar wilayah Kota Pekanbaru
    public const LAT = [0.35, 0.68];
    public const LNG = [101.30, 101.62];

    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'latitude'  => ['required', 'numeric', 'between:' . self::LAT[0] . ',' . self::LAT[1]],
            'longitude' => ['required', 'numeric', 'between:' . self::LNG[0] . ',' . self::LNG[1]],
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.required'  => 'Klik peta untuk menandai lokasi wisma Anda.',
            'longitude.required' => 'Klik peta untuk menandai lokasi wisma Anda.',
            'latitude.between'   => 'Titik harus berada di dalam wilayah Kota Pekanbaru.',
            'longitude.between'  => 'Titik harus berada di dalam wilayah Kota Pekanbaru.',
        ];
    }
}
