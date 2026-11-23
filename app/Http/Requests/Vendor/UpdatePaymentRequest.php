<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $w = $this->user()?->wisma;
        return $w && $w->status === 'approved';
    }

    public function rules(): array
    {
        return ['payment_status' => ['required', 'in:paid,failed']];
    }
}
