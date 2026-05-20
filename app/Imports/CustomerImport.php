<?php

namespace App\Imports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\ToModel;

class CustomerImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Customer([
            //
            'customer_name'     => $row['0'],
            'email'    => $row['1'], 
            'phone'    => $row['2'],
            'country'    => $row['3'],
            'state'    => $row['4'],
            'city'    => $row['5'],
            'address'    => $row['6'],
            'postal_code'    => $row['7'],
            'pan'    => $row['8'],
            'gstin'    => $row['9'],


           
        ]);
    }
    public function rules(): array
    {
        return [
            'customer_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|string', 
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
            'postal_code' => 'required',
            'pan' => 'required',
            'gstin' => 'required',
        ];
    }
}
