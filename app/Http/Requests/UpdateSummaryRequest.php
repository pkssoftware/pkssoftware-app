<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSummaryRequest extends FormRequest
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
            'invoice_number' => 'required|unique:summaries,invoice_number,' . $this->summary->id,
            'invoice_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'billable_amount' => 'required|numeric|min:0',
            'gst_rate' => 'required|numeric|min:0|max:100',
            'gst_amount' => 'required|numeric|min:0',
            'invoice_amount' => 'required|numeric|min:0',
            'received_amount' => 'required|numeric|min:0',
            'balance_amount' => 'required|numeric|min:0',
            'expenses_amount' => 'required|numeric|min:0',
            'profit_amount' => 'required|numeric|min:0'
        ];
    }
}
