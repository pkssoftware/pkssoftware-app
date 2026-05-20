<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatementRequest extends FormRequest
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
            'customer_id' => 'required|string|max:255',
            'proposal_id' => 'required|integer',
            'proposal_date' => 'required|date',
            'sow_date' => 'required|date',
            'project_deployment_date' => 'required|date',
            'project_completion_date' => 'required|date',
            
            'product_id' => 'required|integer',
            
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:255',
            'project_cost' => 'required|numeric|min:0',
            'gst_rate' => 'required|numeric|min:0',
            'gst_value' => 'required|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'completion_time' => 'required|string|max:255',
            'payment_terms' => 'required|string|max:255',
            'status' => 'required|string|max:255',
        ];
    }
}
