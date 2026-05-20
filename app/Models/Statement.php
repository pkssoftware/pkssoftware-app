<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Statement extends Model
{
    //
    use HasFactory;
        protected $fillable = [
        'customer_id','proposal_id','proposal_date', 'sow_date','project_deployment_date','project_completion_date',
        'product_id','quantity','unit',
        'project_cost','gst_rate','gst_value','total_cost','completion_time','payment_terms',
        'status'
        
    ];
}
