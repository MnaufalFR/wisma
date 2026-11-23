<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class StoreWismaDetailRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100'],
            'address'     => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:30', 'max:2000'],
            'phone'       => ['required', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama wisma', 'address' => 'alamat', 'description' => 'deskripsi', 'phone' => 'nomor HP'];
    }

    public function messages(): array
    {
        return [
            'phone.regex'     => 'Gunakan nomor HP Indonesia yang valid, contoh 081234567890.',
            'description.min' => 'Deskripsi minimal 30 karakter agar calon tamu mendapat gambaran jelas.',
        ];
    }
}
