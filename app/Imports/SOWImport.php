<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use App\Models\SOW;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SOWImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    
     public function model(array $row)
    {
        return new SOW([
            //
            'SOW_number'     => $row['0'],
            'customer_id'     => $row['1'],
            'proposal_id'    => $row['2'], 
            'proposal_date'    => $row['3'],
            'sow_date'    => $row['4'],
            'project_start_date'    => $row['5'],
            'project_completion_date'    => $row['6'],
            'project_deployment'    => $row['7'],
            'project_delivery_eta'    => $row['8'],
            'product_id'    => $row['9'],
            'product_description'    => $row['10'],
            'quantity'    => $row['11'],
            'unit'    => $row['12'],
            'project_cost'    => $row['13'],
            'gst_rate'    => $row['14'],
            'gst_value'    => $row['15'],
            'total_cost'    => $row['16'],
            'status'    => $row['17'],
         
           
        ]);
    }
    public function rules(): array
    {
        return [
            'sow_number' => 'required',
            'customer_id' => 'required|integer',
            'proposal_id' => 'required|integer',
            'proposal_date' => 'required|date',
            'sow_date' => 'required|date',
            'project_start_date' => 'required|date',
            'project_completion_date' => 'required|date',
            'project_deployment' => 'required|date',
            'project_delivery_eta' => 'required|date',
            'product_id' => 'required|integer',
            'product_description' => 'required|string',
            'quantity' => 'required|numeric',
            'unit' => 'required|string',
            'project_cost' => 'required|numeric',
            'gst_rate' => 'required|numeric',
            'gst_value' => 'required|numeric',
            'total_cost' => 'required|numeric',
            'status' => 'required|string',
        ];
    }
    public function collection(Collection $rows)
    {
        foreach ($rows as $row)
        {
            if (!$row['sow_number'] || !$row['customer_id'] || !$row['proposal_id'] || !$row['proposal_date'] || !$row['sow_date'] || !$row['project_start_date'] || !$row['project_completion_date'] || !$row['project_deployment'] || !$row['project_delivery_eta'] || !$row['product_id'] || !$row['product_description'] || !$row['quantity'] || !$row['unit'] || !$row['project_cost'] || !$row['gst_rate'] || !$row['gst_value'] || !$row['total_cost'] || !$row['status']) {
                continue;
            }
            $sowdata = SOW::where('sow_number', $row['sow_number'])->first();
            if($sowdata){
                $sowdata->update([
                    'customer_id' => $row['customer_id'],
                    'proposal_id' => $row['proposal_id'],
                    'proposal_date' => $row['proposal_date'],
                    'sow_date' => $row['sow_date'],
                    'project_start_date' => $row['project_start_date'],
                    'project_completion_date' => $row['project_completion_date'],
                    'project_deployment' => $row['project_deployment'],
                    'project_delivery_eta' => $row['project_delivery_eta'],
                    'product_id' => $row['product_id'],
                    'product_description' => $row['product_description'],
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'project_cost' => $row['project_cost'],
                    'gst_rate' => $row['gst_rate'],
                    'gst_value' => $row['gst_value'],
                    'total_cost' => $row['total_cost'],
                    'status' => $row['status'],
                ]);
            }else{
                SOW::create([
                    'sow_number' => $row['sow_number'],
                    'customer_id' => $row['customer_id'],
                    'proposal_id' => $row['proposal_id'],
                    'proposal_date' => $row['proposal_date'],
                    'sow_date' => $row['sow_date'],
                    'project_start_date' => $row['project_start_date'],
                    'project_completion_date' => $row['project_completion_date'],
                    'project_deployment' => $row['project_deployment'],
                    'project_delivery_eta' => $row['project_delivery_eta'],
                    'product_id' => $row['product_id'],
                    'product_description' => $row['product_description'],
                    'quantity' => $row['quantity'],
                    'unit' => $row['unit'],
                    'project_cost' => $row['project_cost'],
                    'gst_rate' => $row['gst_rate'],
                    'gst_value' => $row['gst_value'],
                    'total_cost' => $row['total_cost'],
                    'status' => $row['status'],
                ]);
            }
        }
    }
}
