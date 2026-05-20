<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Summary extends Model
{
    //
    use HasFactory;
        protected $fillable = [
        'invoice_number','invoice_date','customer_name','billable_amount','gst_rate','gst_amount','invoice_amount','received_amount','balance_amount','expenses_amount','profit_amount'
      
        
    ];
}
