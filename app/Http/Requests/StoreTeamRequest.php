<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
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
            'team_name' => 'required|string|max:255',
            'payment_date' => 'required|date',
            'paid_amount' => 'required|numeric|min:0',
            'charges_amount' => 'required|numeric|min:0',
            'gst_rate' => 'required|numeric|min:0',
            'gst_amount' => 'required|numeric|min:0',
            'invoice_amount' => 'required|numeric|min:0',
            'balance_amount' => 'required|numeric|min:0',
            //
        ];
    }
}
