<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\InvoiceItem;

class InvoiceItem extends Model
{
    use HasFactory;

     protected $fillable = [
        
        'invoice_number',
        'item_slno',
        'milestone_number',
        'product_code',
        'product_description',
        'sac_code', 
        'quantity',
        'uom',  
        'product_price',
        'ext_value',
        'gst_rate',
        'gst_value',
            'net_value',
            
    ];

    
}