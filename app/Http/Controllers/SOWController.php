<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use App\Models\SOW;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class SOWController extends Controller
{
    //
    public function index()
    {
        
        $sowdata = SOW::all();
        return view('sow_import', compact('sowdata'));
    }
    public function importExcelData(Request $request)
    {
        $request->validate([
            'import_file' => [
                'required',
                'file'
            ],
        ]);
        Excel::import(new SOWImport, $request->import_file);
        return redirect()->back()->with('status', 'Imported Successfully');
    }
    public function downloadPDF($id)
    {
        $date = Carbon::now();


        $monthName = $date->format('F');
        // 1. Fetch data from database
        $sowdata = SOW::findOrFail($id);
        
   
       

        // 2. Load the blade view and pass data
        $pdf = Pdf::loadView('sow', compact('sowdata', ));

        // 3. Download or Stream the PDF
        return $pdf->download('sow_'.$sowdata->id.'.pdf');
    }
    
    public function export($type) {
        $sowdata = SOW::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Id');
        $sheet->setCellValue('B1', 'SOW Number');
        $sheet->setCellValue('C1', 'Customer Id');
        $sheet->setCellValue('D1', 'Proposal Id');
        $sheet->setCellValue('E1', 'Proposal Date');
        $sheet->setCellValue('F1', 'SOW Date');
        $sheet->setCellValue('A1', 'Id');
        $sheet->setCellValue('B1', 'SOW Number');
        $sheet->setCellValue('C1', 'Customer Id');
        $sheet->setCellValue('D1', 'Proposal Id');
        $sheet->setCellValue('E1', 'Proposal Date');
        $sheet->setCellValue('F1', 'SOW Date');
        $sheet->setCellValue('G1', 'Project Start Date');
        $sheet->setCellValue('H1', 'Project Completion Date');
        $sheet->setCellValue('I1', 'Project Deployment');
        $sheet->setCellValue('J1', 'Project Delivery ETA');
        $sheet->setCellValue('K1', 'Product Id');
        $sheet->setCellValue('L1', 'Product Description');
        $sheet->setCellValue('M1', 'Quantity');
        $sheet->setCellValue('N1', 'Unit');
        $sheet->setCellValue('O1', 'Project Cost');
        $sheet->setCellValue('P1', 'GST Rate');
        $sheet->setCellValue('Q1', 'GST Value');
        $sheet->setCellValue('R1', 'Total Cost');
        $sheet->setCellValue('S1', 'Status');
        $sheet->setCellValue('T1', 'Created At');
        $sheet->setCellValue('U1', 'Updated At');
        $rows = 2;
        foreach($sowdata as $sowDetails){
        $sheet->setCellValue('A' . $rows, $sowDetails['id']);
        $sheet->setCellValue('B' . $rows, $sowDetails['sow_number']);
        $sheet->setCellValue('C' . $rows, $sowDetails['customer_id']);
        $sheet->setCellValue('D' . $rows, $sowDetails['proposal_id']);
        $sheet->setCellValue('E' . $rows, $sowDetails['proposal_date']);
        $sheet->setCellValue('F' . $rows, $sowDetails['sow_date']);
        $sheet->setCellValue('G' . $rows, $sowDetails['project_start_date']);
        $sheet->setCellValue('H' . $rows, $sowDetails['project_completion_date']);
        $sheet->setCellValue('I' . $rows, $sowDetails['project_deployment']);
        $sheet->setCellValue('J' . $rows, $sowDetails['project_delivery_eta']);
        $sheet->setCellValue('K' . $rows, $sowDetails['product_id']);
        $sheet->setCellValue('L' . $rows, $sowDetails['product_description']);
        $sheet->setCellValue('M' . $rows, $sowDetails['quantity']);
        $sheet->setCellValue('N' . $rows, $sowDetails['unit']);
        $sheet->setCellValue('O' . $rows, $sowDetails['project_cost']);
        $sheet->setCellValue('P' . $rows, $sowDetails['gst_rate']);
        $sheet->setCellValue('Q' . $rows, $sowDetails['gst_value']);
        $sheet->setCellValue('R' . $rows, $sowDetails['total_cost']);
         $sheet->setCellValue('S' . $rows, $sowDetails['status']);
         $sheet->setCellValue('T' . $rows, $sowDetails['created_at']);
        $sheet->setCellValue('U' . $rows, $sowDetails['updated_at']);
        $rows++;
        }
        $fileName = "sow.".$type;
        if($type == 'xlsx') {
        $writer = new Xlsx($spreadsheet);
        } else if($type == 'xls') {
        $writer = new Xls($spreadsheet);
        }

        $writer->save("export/".$fileName);
        header("Content-Type: application/vnd.ms-excel");
        return redirect(url('/')."/export/".$fileName);
    }

}

