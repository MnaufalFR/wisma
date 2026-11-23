<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentsRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        $reg = session('vendor_reg', []);
        $file = ['file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'];

        return [
            'ktp'  => array_merge([Rule::requiredIf(empty($reg['ktp_path']))], $file),
            'izin' => array_merge([Rule::requiredIf(empty($reg['izin_path']))], $file),
        ];
    }

    public function messages(): array
    {
        return [
            'ktp.required'  => 'Unggah foto atau scan KTP pemilik.',
            'izin.required' => 'Unggah surat izin usaha wisma.',
            '*.mimes'       => 'Format berkas harus JPG, PNG, atau PDF.',
            '*.max'         => 'Ukuran berkas maksimal 4 MB.',
        ];
    }
}
