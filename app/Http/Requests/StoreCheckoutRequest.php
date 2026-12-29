<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:32'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:120'],
            'delivery_note' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:kbzpay,wavepay,cash_on_delivery'],
        ];
    }
}
