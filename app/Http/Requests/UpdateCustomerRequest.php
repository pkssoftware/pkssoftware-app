<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
             'customer_name' => 'required|string|max:255',
            'email' => 'required|string|max:128|unique:customers,email,'.$this->customer->id,
            'phone' => 'required|string|max:10',
            'country' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'address_line1' => 'required|string|max:100',
             'address_line2' => 'required|string|max:100',
            'pin_code' => 'required|string|max:6',
            'pan' => 'required|string|max:10',
            'gstin' => 'required|string|max:15',
        ];
    }
}
