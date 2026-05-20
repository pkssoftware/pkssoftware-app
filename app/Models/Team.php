<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Team extends Model
{
    //
    use HasFactory;
        protected $fillable = [
        'team_name','payment_date','paid_amount','charges_amount','gst_rate','gst_amount','invoice_amount','balance_amount',
        
        
      
        
    ];
}
