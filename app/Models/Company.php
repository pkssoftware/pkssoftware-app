<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'company_name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'address',
        'pincode',
        'pan',
        'gstin',

    ];
}
