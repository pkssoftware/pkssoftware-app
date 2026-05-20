<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;


class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
    */
    public function index()
    {
        
        $invoices = Invoice::all();
        return view('invoice_export', compact('invoices'));
    }
    public function generatePDF()
    {
        $data = [

            [
                'slno' => 1,
                'itemcode' => '6',
                'description' => 'AMC for Real Esate Mobile Apps & Website',
                'saccode' => '998319',
                'quantity' => 1,
                'unit' => 'Lot',
                'unitprice' => '48,750.00',
                'totalvalue' => '48,750.00'
            ],
     
        ];

        $pdf = Pdf::loadView('invoice4', ['data' => $data]);
       
        return $pdf->download('invoice.pdf');
    } 
    public function downloadPDF($id)
    {
        $date = Carbon::now();


        $monthName = $date->format('F');
        // 1. Fetch data from database
        $invoice = Invoice::findOrFail($id);
        $invoice_items = InvoiceItem::where('id', $id)->get(); // Data from table 2
   
       

        // 2. Load the blade view and pass data
        $pdf = Pdf::loadView('invoice3', compact('invoice', 'invoice_items'));

        // 3. Download or Stream the PDF
        return $pdf->download('invoice_'.$invoice->id.'.pdf');
    }
    public function export($type) {
        $invoices = Invoice::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Id');
        $sheet->setCellValue('B1', 'Invoice Number');
        $sheet->setCellValue('C1', 'Invoice Date');
        $sheet->setCellValue('D1', 'Reference No');
        $sheet->setCellValue('E1', 'Ref Date');
        $sheet->setCellValue('F1', 'Customer Id');
        $sheet->setCellValue('G1', 'Customer Name');
        $sheet->setCellValue('H1', 'Email');
        $sheet->setCellValue('I1', 'Phone');
        $sheet->setCellValue('J1', 'Country');
        $sheet->setCellValue('K1', 'State');
        $sheet->setCellValue('L1', 'City');
        $sheet->setCellValue('M1', 'Address Line 1');
        $sheet->setCellValue('N1', 'Address Line 2');
        $sheet->setCellValue('O1', 'Pin Code');
        $sheet->setCellValue('P1', 'Pan');
        $sheet->setCellValue('Q1', 'Gstin');
        $sheet->setCellValue('R1', 'Product Price');
        $sheet->setCellValue('S1', 'Ext Value');
        $sheet->setCellValue('T1', 'Gst Rate');
        $sheet->setCellValue('U1', 'Gst Value');
        $sheet->setCellValue('V1', 'Invoice Value');
        $sheet->setCellValue('W1', 'Roundoff');
        $sheet->setCellValue('X1', 'Total Advance');
        $sheet->setCellValue('Y1', 'Net Value');
        $sheet->setCellValue('Z1', 'Invoice Status');
        $sheet->setCellValue('AA1', 'Release Status');
        $sheet->setCellValue('AB1', 'Amount in Words');
        $sheet->setCellValue('AC1', 'Payment Status');
        $sheet->setCellValue('AD1', 'Payment Method');
        $sheet->setCellValue('AE1', 'Payment Date');
        $sheet->setCellValue('AF1', 'Payment Amount');
        $sheet->setCellValue('AG1', 'Payment Reference');
        $sheet->setCellValue('AH1', 'Notes');
        $sheet->setCellValue('AI1', 'Terms & Conditions');
        $sheet->setCellValue('AJ1', 'Created By');
        $sheet->setCellValue('AK1', 'Updated By');
        $sheet->setCellValue('AL1', 'Created At');
        $sheet->setCellValue('AM1', 'Updated At');
        $rows = 2;
        foreach($invoices as $invoice){
        $sheet->setCellValue('A' . $rows, $invoice['id']);
        $sheet->setCellValue('B' . $rows, $invoice['invoice_number']);
        $sheet->setCellValue('C' . $rows, $invoice['invoice_date']);
        $sheet->setCellValue('D' . $rows, $invoice['reference_no']);
        $sheet->setCellValue('E' . $rows, $invoice['ref_date']);
        $sheet->setCellValue('F' . $rows, $invoice['customer_id']);
        $sheet->setCellValue('G' . $rows, $invoice['Customer_name']);
        $sheet->setCellValue('H' . $rows, $invoice['email']); 
        $sheet->setCellValue('I' . $rows, $invoice['phone']);
        $sheet->setCellValue('J' . $rows, $invoice['country']);
        $sheet->setCellValue('K' . $rows, $invoice['state']);
        $sheet->setCellValue('L' . $rows, $invoice['city']); 
         $sheet->setCellValue('M' . $rows, $invoice['address_line1']);
        $sheet->setCellValue('N' . $rows, $invoice['address_line2']);
        $sheet->setCellValue('O' . $rows, $invoice['pin_code']);
        $sheet->setCellValue('P' . $rows, $invoice['pan']);
        $sheet->setCellValue('Q' . $rows, $invoice['gstin']); 
        $sheet->setCellValue('R' . $rows, $invoice['product_price']);
        $sheet->setCellValue('S' . $rows, $invoice['ext_value']);
        $sheet->setCellValue('T' . $rows, $invoice['gst_rate']);
        $sheet->setCellValue('U' . $rows, $invoice['gst_value']); 
        $sheet->setCellValue('V' . $rows, $invoice['invoice_value']);
        $sheet->setCellValue('W' . $rows, $invoice['roundoff']);
        $sheet->setCellValue('X' . $rows, $invoice['total_advance']);
         $sheet->setCellValue('Y' . $rows, $invoice['net_value']);
        $sheet->setCellValue('Z' . $rows, $invoice['invoice_status']);
         $sheet->setCellValue('AA' . $rows, $invoice['release_status']);
         $sheet->setCellValue('AB' . $rows, $invoice['amountinwords']);
         $sheet->setCellValue('AC' . $rows, $invoice['payment_status']);
         $sheet->setCellValue('AD' . $rows, $invoice['payment_method']);
         $sheet->setCellValue('AE' . $rows, $invoice['payment_date']);
         $sheet->setCellValue('AF' . $rows, $invoice['payment_amount']);
          $sheet->setCellValue('AG' . $rows, $invoice['payment_reference']);
          $sheet->setCellValue('AH' . $rows, $invoice['notes']);
          $sheet->setCellValue('AI' . $rows, $invoice['terms_conditions']);
          $sheet->setCellValue('AJ' . $rows, $invoice['created_by']);
          $sheet->setCellValue('AK' . $rows, $invoice['updated_by']);
        $sheet->setCellValue('AL' . $rows, $invoice['created_at']);
        $sheet->setCellValue('AM' . $rows, $invoice['updated_at']);
       
        $rows++;
        }
        $fileName = "invoice.".$type;
        if($type == 'xlsx') {
        $writer = new Xlsx($spreadsheet);
        } else if($type == 'xls') {
        $writer = new Xls($spreadsheet);
        }

        $writer->save("export/".$fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/')."/export/".$fileName);
    }

    
    

    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
   
    /**
     * Update the specified resource in storage.
     */
   
    /**
     * Remove the specified resource from storage.
     */
    
    

    
    // Create new invoice
    
     
    
}
