<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'address_line1','address_line2',
        'pin_code',
        'pan',
        'gstin',

    ];

}
