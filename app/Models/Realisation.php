<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Realisation extends Model
{
    //
    use HasFactory;

     protected $fillable = [
        'invoice_number','invoice_date',
        'invoice_amount','received_amount','balance_amount',
        'received_date',
        'reference_number','payment_mode',
    ];
}
