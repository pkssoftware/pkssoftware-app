<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            
            'product_name' => 'required|string|max:250',
            'product_description' => 'nullable|string',
            'price' => 'required',
            'sac_code' => 'required|decimal:0',
            'gst_rate' => 'required|decimal:2',

        ];
    }
}
