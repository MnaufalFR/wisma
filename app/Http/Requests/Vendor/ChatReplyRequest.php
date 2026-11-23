<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class ChatReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $w = $this->user()?->wisma;
        return $w && $w->status === 'approved';
    }

    public function rules(): array
    {
        return ['body' => ['required', 'string', 'max:1000']];
    }

    public function messages(): array
    {
        return ['body.required' => 'Tulis pesan balasan terlebih dahulu.'];
    }
}
