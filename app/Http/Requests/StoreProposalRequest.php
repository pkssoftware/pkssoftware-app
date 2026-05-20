<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProposalRequest extends FormRequest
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
                   
               
                    
            'customer_id' => 'required|integer',
            'proposal_date' => 'required|date',
             'product_id' => 'required|integer',
            'quantity' => 'required|integer',
            'unit' => 'required|string|max:20',
            'unit_price' => 'required|numeric',
            'total_price' => 'required|numeric',
            'validity' => 'required|string|max:100',
            'completion_time' => 'required|string|max:100',
            'payment_terms' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ];
    }
}
