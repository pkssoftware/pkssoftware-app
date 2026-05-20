<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\InvoiceItem;

class Invoice extends Model
{
    //
    use HasFactory;

   protected $fillable = [
        'invoice_number',
        'invoice_date',
        'amount',
        'type_of_invoice',
    ];
}
