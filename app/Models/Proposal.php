<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Proposal extends Model
{
    //
        use HasFactory;
        protected $fillable = [
        'customer_id','proposal_date',
        'product_id','quantity','unit','unit_price','total_price',
        'validity','completion_time','payment_terms',
        'status'
        
    ];

}
