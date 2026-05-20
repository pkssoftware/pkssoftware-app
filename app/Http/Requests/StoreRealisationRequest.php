<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRealisationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'invoice_number' => 'required|string|max:25',
            'invoice_date' => 'required|date',
            'invoice_amount' => 'required|numeric',
            'received_amount' => 'required|numeric',
            'balance_amount' => 'required|numeric',
            'received_date' => 'required|date',
            'reference_number' => 'required|string|max:100',
            'payment_mode' => 'required|string|max:100',           
            
        ];
    }
}
