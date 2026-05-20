<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\PdfToText\Pdf;

class PDFController extends Controller
{
    //
    public function generateInvoicePdf(Invoice $invoice)
    {
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));
        return $pdf->stream('invoice-' . $invoice->id . '.pdf'); // To display in browser
        // Or to download:
        // return $pdf->download('invoice-' . $invoice->id . '.pdf');
    }
}
