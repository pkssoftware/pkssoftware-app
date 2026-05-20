<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SOW extends Model
{
    //
    use HasFactory;
    protected $table = 'sowdata';
        protected $fillable = [
        'customer_id','proposal_id','proposal_date', 'sow_date','project_start_date','project_completion_date',
        'project_deployment','project_delivery_eta',
        'product_id','product_description','quantity','unit',
        'project_cost','gst_rate','gst_value','total_cost',
        'status'
        
         
    ];
}
